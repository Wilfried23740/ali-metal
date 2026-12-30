<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use App\Services\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
        $this->actingAs(User::factory()->admin()->create());
    }

    private function files(): array
    {
        return Storage::disk('public')->allFiles();
    }

    private function photo(string $name = 'photo.jpg', int $width = 700): UploadedFile
    {
        return UploadedFile::fake()->image($name, $width, 500);
    }

    /** Fichier dont le type est lu dans le contenu, comme en conditions réelles. */
    private function realFile(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'ali');
        file_put_contents($path, $content);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }

    public function test_a_service_is_created_shown_updated_and_deleted_with_its_image(): void
    {
        $data = ['name' => 'Portes automatiques', 'summary' => 'Résumé', 'description' => 'Texte', 'works' => "Pose\n\n Réglage ", 'sort_order' => 1, 'is_published' => '1', 'image' => $this->photo(), 'image_alt' => 'Une porte'];
        $this->post('/admin/prestations', $data)->assertSessionHasNoErrors()->assertRedirect('/admin/prestations');

        $service = Service::sole();
        $this->assertSame(['Pose', 'Réglage'], $service->works);
        $this->assertFalse($service->image_is_demo);
        $this->get('/prestations/portes-automatiques')->assertOk()->assertSee('Réglage')->assertSee($service->picture()->url());

        $first = $this->files();
        $this->assertNotEmpty($first);
        $this->put('/admin/prestations/portes-automatiques', ['name' => 'Autre nom', 'image' => $this->photo('b.png'), 'is_published' => '0'] + $data)->assertSessionHasNoErrors();
        $this->assertSame([], array_intersect($first, $this->files()), 'Les anciens fichiers doivent être effacés.');
        $this->get('/prestations/portes-automatiques')->assertNotFound();

        $this->put('/admin/prestations/portes-automatiques', ['image' => null, 'remove_image' => '1'] + $data)->assertSessionHasNoErrors();
        $this->assertSame([], $this->files());

        $this->delete('/admin/prestations/portes-automatiques')->assertRedirect('/admin/prestations');
        $this->assertDatabaseCount('services', 0);
    }

    public function test_a_service_with_projects_is_kept(): void
    {
        $project = Project::factory()->create();

        $this->from('/admin')->delete(route('admin.services.destroy', $project->service))->assertSessionHas('error');
        $this->assertModelExists($project->service);
    }

    public function test_dangerous_images_are_rejected_everywhere(): void
    {
        $service = Service::factory()->create();
        $php = '<?php system($_GET["c"]);';
        $png = UploadedFile::fake()->image('x.png', 700, 500);
        $files = [
            $this->realFile('photo.jpg', $php),
            $this->realFile('photo.php', file_get_contents($png->getPathname())),
            $this->realFile('photo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            $this->realFile('photo.png', "\x89PNG\r\n\x1a\n".$php),
            $this->photo('petite.jpg', 200),
            $this->photo('lourde.jpg')->size(11000),
        ];

        foreach ($files as $file) {
            $name = $file->getClientOriginalName();
            $this->put(route('admin.services.update', $service), ['image' => $file])->assertSessionHasErrors('image', null, 'default');
            $this->post('/admin/realisations', ['photos' => [$file]])->assertSessionHasErrors('photos.0');
            $this->put('/admin/parametres', ['logo_file' => $name === 'petite.jpg' ? $files[0] : $file])->assertSessionHasErrors('logo_file');
        }

        $this->assertSame([], $this->files());
    }

    public function test_a_project_is_a_draft_until_published_and_its_photos_can_be_ordered(): void
    {
        $data = ['service_id' => Service::factory()->create()->id, 'title' => 'Portail test', 'description' => 'Texte', 'is_demo' => '0', 'is_featured' => '0', 'is_published' => '0'];
        $this->post('/admin/realisations', $data + ['photos' => [$this->photo('1.jpg'), $this->photo('2.jpg'), $this->photo('3.jpg')]])->assertSessionHasNoErrors();
        $project = Project::sole();
        [$one, $two, $three] = $project->images->modelKeys();
        $this->get('/realisations/portail-test')->assertNotFound();

        $order = fn () => $project->images()->pluck('id')->all();
        $move = fn (int $id, string $to) => $this->patch("/admin/realisations/portail-test/photos/$id/ordre", ['to' => $to])->assertSessionHasNoErrors();
        $move($three, 'cover');
        $this->assertSame([$three, $one, $two], $order());
        $move($two, 'before');
        $this->assertSame([$three, $two, $one], $order());
        $move($three, 'after');
        $this->assertSame([$two, $three, $one], $order());

        $this->patch("/admin/realisations/portail-test/photos/$one", ['alt' => 'Portail ouvert']);
        $this->put('/admin/realisations/portail-test', ['is_published' => '1'] + $data)->assertSessionHasNoErrors();
        $this->get('/realisations/portail-test')->assertOk()->assertSee('Portail ouvert')->assertDontSee('Illustration');

        $before = count($this->files());
        $this->delete("/admin/realisations/portail-test/photos/$one");
        $this->assertLessThan($before, count($this->files()));
        $this->delete('/admin/realisations/portail-test');
        $this->assertSame([], $this->files());
        $this->assertDatabaseCount('project_images', 0);
    }

    public function test_a_photo_cannot_be_changed_through_another_project(): void
    {
        $image = ProjectImage::factory()->create();
        $other = Project::factory()->create();

        $this->delete("/admin/realisations/$other->slug/photos/$image->id")->assertNotFound();
        $this->assertModelExists($image);
    }

    public function test_products_are_managed_and_prices_updated_together(): void
    {
        $this->post('/admin/familles', ['name' => 'Vitrages', 'sort_order' => 1, 'is_published' => '1'])->assertSessionHasNoErrors();
        $service = Service::factory()->create();
        $data = ['product_category_id' => ProductCategory::sole()->id, 'name' => 'Verre clair', 'summary' => 'Résumé', 'unit' => 'm2', 'price_type' => 'fixed', 'price' => 11000, 'availability' => 'in_stock', 'sort_order' => 0, 'is_demo' => '0', 'is_featured' => '1', 'is_published' => '1', 'services' => [$service->id]];

        $this->post('/admin/articles', ['price' => ''] + $data)->assertSessionHasErrors('price');
        $this->post('/admin/articles', $data)->assertSessionHasNoErrors();
        $product = Product::sole();
        $this->assertTrue($product->price_updated_on->isToday());
        $this->get('/materiaux')->assertSee('Verre clair')->assertSee("11\u{202F}000")->assertDontSee("Catalogue d'exemple");
        $this->get("/prestations/$service->slug")->assertSee('Verre clair');

        $this->travel(3)->days();
        $onRequest = Product::factory()->onRequest()->create();
        $this->patch('/admin/articles/prix', ['prices' => [$product->id => '12500', $onRequest->id => '5']])->assertSessionHas('status', 'Prix modifiés : 1.');
        $this->assertSame([12500, null], [$product->fresh()->price, $onRequest->fresh()->price]);
        $this->assertTrue($product->fresh()->price_updated_on->isToday());
        $this->patch('/admin/articles/prix', ['prices' => [$product->id => '-5']])->assertSessionHasErrors("prices.$product->id");

        $this->put('/admin/articles/verre-clair', ['price_type' => 'on_request', 'price' => '', 'services' => []] + $data)->assertSessionHasNoErrors();
        $this->assertNull($product->fresh()->price);
        $this->assertCount(0, $product->services()->get());
        $this->from('/admin')->delete('/admin/familles/vitrages')->assertSessionHas('error');
        $this->delete('/admin/articles/verre-clair');
        $this->assertModelMissing($product);
    }

    public function test_quote_requests_are_filtered_processed_and_deleted_with_their_file(): void
    {
        Storage::disk('local')->put('quotes/abc.pdf', 'contenu');
        $quote = QuoteRequest::factory()->create(['full_name' => 'Personne Une']);
        $quote->forceFill(['attachment_path' => 'quotes/abc.pdf', 'attachment_name' => '<b>plan</b>.pdf', 'attachment_mime' => 'application/pdf', 'attachment_size' => 7])->save();
        QuoteRequest::factory()->create(['full_name' => 'Personne Deux', 'status' => 'archived']);

        $this->get('/admin')->assertOk()->assertSee('Personne Une');
        $this->get('/admin/demandes?statut=new')->assertSee('Personne Une')->assertDontSee('Personne Deux');
        $this->get('/admin/demandes?q=Deux')->assertSee('Personne Deux')->assertDontSee('Personne Une');
        $this->get('/admin/demandes?statut[]=x&q[]=y')->assertOk();
        $this->get("/admin/demandes/$quote->id")->assertOk()->assertDontSee('<b>plan</b>', false);

        $file = $this->get("/admin/demandes/$quote->id/fichier")->assertOk();
        $this->assertStringStartsWith('attachment;', $file->headers->get('Content-Disposition'));
        $this->assertSame('contenu', $file->streamedContent());

        $this->put("/admin/demandes/$quote->id", ['status' => 'inconnu'])->assertSessionHasErrors('status');
        $this->put("/admin/demandes/$quote->id", ['status' => 'quote_sent'])->assertSessionHasNoErrors();
        $this->assertSame('quote_sent', $quote->fresh()->status->value);

        $this->delete("/admin/demandes/$quote->id");
        Storage::disk('local')->assertMissing('quotes/abc.pdf');
        $this->assertModelMissing($quote);
    }

    public function test_settings_change_the_public_site(): void
    {
        $data = ['name' => 'ALI METALU', 'slogan' => 'Un autre slogan', 'phone' => '+237 600 00 00 00', 'whatsapp' => '600000000', 'facebook' => 'https://facebook.com/exemple', 'legal_notice' => 'Texte légal'];

        $this->put('/admin/parametres', ['whatsapp' => '12', 'facebook' => 'javascript:alert(1)'] + $data)->assertSessionHasErrors(['whatsapp', 'facebook']);
        $this->put('/admin/parametres', $data + ['hero_file' => $this->photo('hero.jpg', 1300), 'logo_file' => $this->photo('logo.png', 200)])->assertSessionHasNoErrors();
        $settings = app(SettingsRepository::class);
        $this->get('/')->assertSee('Un autre slogan')->assertSee('wa.me/237600000000')->assertSee('https://facebook.com/exemple')->assertSee($settings->get('logo'))->assertSee($settings->get('hero_image'));
        $this->get('/mentions-legales')->assertSee('Texte légal');

        $this->put('/admin/parametres', ['whatsapp' => '', 'phone' => '', 'remove_logo' => '1', 'remove_hero' => '1'] + $data)->assertSessionHasNoErrors();
        $this->assertSame([], $this->files());
        $this->get('/')->assertDontSee('wa.me')->assertDontSee('tel:');
    }

    public function test_the_illustration_notice_disappears_with_the_last_example(): void
    {
        $notice = 'Certaines images du site sont des illustrations';
        $product = Product::factory()->create(['is_demo' => false, 'image_is_demo' => true]);
        $project = Project::factory()->create(['is_demo' => true]);
        $this->get('/mentions-legales')->assertOk()->assertSee($notice);

        // Tant que l'image de « Du plan à l'ouvrage » est une illustration, la phrase reste.
        config(['app.plan_is_illustration' => false]);
        $this->get('/mentions-legales')->assertSee($notice);
        $project->delete();
        $this->get('/mentions-legales')->assertSee($notice);
        $product->update(['image_is_demo' => false]);
        $this->get('/mentions-legales')->assertOk()->assertDontSee($notice)->assertDontSee('<h2>Images</h2>', false)->assertSee('Cookies');

        config(['app.plan_is_illustration' => true]);
        $this->get('/mentions-legales')->assertSee($notice);
    }

    public function test_demo_content_is_removed_from_the_settings_page(): void
    {
        Product::factory()->create(['is_demo' => true]);
        $real = Product::factory()->create();
        Project::factory()->create(['is_demo' => true]);

        $this->get('/admin/parametres')->assertSee('Supprimer les exemples');
        $this->delete('/admin/parametres/exemples')->assertRedirect('/admin/parametres');
        $this->assertSame([$real->id], Product::pluck('id')->all());
        $this->assertDatabaseCount('projects', 0);
        $this->get('/admin/parametres')->assertDontSee('Supprimer les exemples');
    }
}
