<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QuoteRequest;
use App\Services\MaterialList;
use App\Services\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class MaterialsTest extends TestCase
{
    use RefreshDatabase;

    private function withList(array $quantities): static
    {
        return $this->withCookie(MaterialList::COOKIE, json_encode($quantities));
    }

    private function contact(array $changes = []): array
    {
        return $changes + ['full_name' => 'Personne Exemple', 'phone' => '600000000', 'city' => 'Yaoundé', 'started_at' => Crypt::encryptString((string) now()->subMinute()->timestamp)];
    }

    public function test_the_catalogue_is_hidden_while_empty(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Ma liste')->assertDontSee('Acheter des matériaux');
        $this->get('/materiaux')->assertOk()->assertSee('Aucun article');
    }

    public function test_products_are_filtered_searched_and_hidden_when_unpublished(): void
    {
        [$glass, $locks] = ProductCategory::factory()->createMany([['name' => 'Vitrages'], ['name' => 'Serrures']]);
        Product::factory()->for($glass, 'category')->create(['name' => 'Verre clair', 'reference' => 'V100%']);
        $lock = Product::factory()->for($locks, 'category')->create(['name' => 'Cylindre', 'price_type' => 'from', 'price' => 4500]);
        $draft = Product::factory()->for($locks, 'category')->draft()->create(['name' => 'Brouillon']);
        $hidden = Product::factory()->for(ProductCategory::factory()->draft(), 'category')->create(['name' => 'Masqué']);

        $this->get('/')->assertSee('Acheter des matériaux');
        $this->get('/materiaux')->assertSee('Verre clair')->assertSee('À partir de')->assertDontSee('Brouillon')->assertDontSee('Masqué');
        $this->get('/materiaux?famille=serrures')->assertSee('Cylindre')->assertDontSee('Verre clair');
        $this->get('/materiaux?q=clair+verre')->assertSee('Verre clair')->assertDontSee('Cylindre');
        $this->get('/materiaux?q=%25')->assertSee('Verre clair')->assertDontSee('Cylindre');
        $this->get('/materiaux?q=<script>')->assertOk()->assertDontSee('<script>"', false)->assertSee('Aucun article');
        $this->get('/materiaux?famille=inconnue')->assertNotFound();
        $this->get('/materiaux?q[]=x')->assertNotFound();
        $this->get("/materiaux/$lock->slug")->assertOk()->assertSee('application/ld+json', false);
        $this->get("/materiaux/$draft->slug")->assertNotFound();
        $this->get("/materiaux/$hidden->slug")->assertNotFound();
        $this->get('/sitemap.xml')->assertSee("/materiaux/$lock->slug")->assertDontSee($draft->slug);
    }

    public function test_demo_products_are_not_labelled_nor_indexed(): void
    {
        $product = Product::factory()->create(['is_demo' => true]);

        $this->get('/materiaux')->assertDontSee("Catalogue d'exemple", false)->assertDontSee('Exemple')->assertSee('noindex', false);
        $this->get("/materiaux/$product->slug")->assertDontSee('Exemple')->assertSee('noindex', false)->assertDontSee('schema.org/Offer', false)->assertDontSee('"Product"', false);
        $this->get('/sitemap.xml')->assertDontSee('/materiaux');
    }

    public function test_articles_are_added_updated_and_removed(): void
    {
        $bar = Product::factory()->create(['unit' => 'bar', 'price' => 1500]);
        $glass = Product::factory()->create(['unit' => 'm2', 'price' => 1000]);
        $list = fn ($response) => json_decode($response->getCookie(MaterialList::COOKIE)->getValue(), true);

        $added = $this->from('/materiaux?famille=x')->post("/ma-liste/$bar->slug", ['quantity' => 1])->assertRedirect('/materiaux?famille=x')->assertSessionHas('list_notice');
        $this->assertEquals([$bar->id => 1], $list($added));
        $this->assertEquals([$bar->id => 4], $list($this->withList([$bar->id => 1])->post("/ma-liste/$bar->slug", ['quantity' => 2.4])));
        $this->from('https://ailleurs.test/x')->post("/ma-liste/$bar->slug", ['quantity' => 1])->assertRedirect('/materiaux');

        $this->withList([$bar->id => 2, $glass->id => 2.5])->get('/ma-liste')->assertOk()->assertSee('Ma liste (2)')->assertSee("5\u{202F}500")->assertSee("2\u{202F}500");
        $updated = $list($this->patch('/ma-liste', ['quantities' => [$bar->id => 0, $glass->id => '3.25', 999999 => 4]]));
        $this->assertEquals([$glass->id => 3.25], $updated);
        $this->assertEquals([$glass->id => 2.5], $list($this->delete("/ma-liste/$bar->slug")));

        foreach ([0, -1, 'abc', 100000, null] as $quantity) {
            $this->post("/ma-liste/$bar->slug", ['quantity' => $quantity])->assertSessionHasErrors('quantity');
        }
        $this->post('/ma-liste/'.Product::factory()->draft()->create()->slug, ['quantity' => 1])->assertNotFound();
    }

    public function test_a_damaged_or_outdated_list_is_harmless(): void
    {
        $draft = Product::factory()->draft()->create();

        foreach (['pas du json', '"x"', '{"a":1,"5":"x","7":-3}', '['.str_repeat('1,', 500).'1]', "{\"$draft->id\":2}"] as $value) {
            $this->withCookie(MaterialList::COOKIE, $value)->get('/ma-liste')->assertOk()->assertSee('Votre liste est vide');
        }
    }

    public function test_the_list_is_sent_with_the_prices_of_the_day(): void
    {
        $fixed = Product::factory()->create(['name' => 'Roulette', 'price' => 1000]);
        $request = Product::factory()->onRequest()->create(['name' => 'Verre trempé', 'unit' => 'm2']);

        $response = $this->withList([$fixed->id => 3, $request->id => 1.5])->post('/ma-liste', $this->contact())->assertRedirect('/ma-liste')->assertSessionHas('quote_sent');
        $this->assertSame('{}', $response->getCookie(MaterialList::COOKIE)->getValue());

        $quote = QuoteRequest::sole();
        $fixed->update(['price' => 9999]);
        $this->assertSame([['Roulette', 1000], ['Verre trempé', null]], array_map(fn ($item) => [$item['name'], $item['price']], $quote->items));
        $this->assertEquals([3, 1.5], array_column($quote->items, 'quantity'));
        $this->assertSame('Liste de matériaux', $quote->subject());
    }

    public function test_sending_is_validated_and_protected(): void
    {
        $product = Product::factory()->create();

        $this->post('/ma-liste', $this->contact())->assertRedirect('/ma-liste');
        $this->withList([$product->id => 1]);
        $this->post('/ma-liste', $this->contact(['phone' => 'abc']))->assertRedirect('/ma-liste#envoyer')->assertSessionHasErrors('phone');
        $this->post('/ma-liste', $this->contact(['website' => 'spam']))->assertSessionHas('quote_sent');
        $this->assertDatabaseCount('quote_requests', 0);
        $this->post('/ma-liste', $this->contact());
        $this->post('/ma-liste', $this->contact());
        $this->post('/ma-liste', $this->contact())->assertRedirect('/ma-liste#envoyer')->assertSessionHasErrors('form');
        $this->assertDatabaseCount('quote_requests', 2);
    }

    public function test_the_whatsapp_message_contains_the_list(): void
    {
        $product = Product::factory()->create(['name' => 'Roulette', 'price' => 1000]);
        $this->withList([$product->id => 3])->get('/ma-liste')->assertDontSee('Envoyer par WhatsApp');

        app(SettingsRepository::class)->set(['whatsapp' => '600000000']);
        $this->get('/ma-liste')->assertSee('Envoyer par WhatsApp')->assertSee(rawurlencode('- 3 x Roulette (pièce)'));
    }
}
