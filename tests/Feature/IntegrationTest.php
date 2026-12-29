<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

/** Une modification faite dans l'administration doit se voir partout sur le site public. */
class IntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    private function service(array $changes = []): array
    {
        return $changes + ['name' => 'Ferronnerie', 'summary' => 'Résumé', 'description' => 'Texte', 'sort_order' => 1, 'is_published' => '1'];
    }

    public function test_hiding_a_service_removes_it_everywhere(): void
    {
        $this->post('/admin/prestations', $this->service())->assertSessionHasNoErrors();
        $service = Service::sole();
        $project = Project::factory()->for($service)->create(['title' => 'Portail visible']);
        $product = Product::factory()->create(['name' => 'Article lié']);
        $product->services()->attach($service);
        $pages = ['/', '/prestations', '/demander-un-devis', '/realisations', '/a-propos', "/materiaux/$product->slug", '/sitemap.xml'];

        foreach (['/', '/prestations', '/demander-un-devis', "/materiaux/$product->slug"] as $url) {
            $this->get($url)->assertOk()->assertSee('Ferronnerie');
        }
        $this->get('/realisations')->assertSee('Portail visible');
        $this->get('/sitemap.xml')->assertSee('/prestations/ferronnerie')->assertSee("/realisations/$project->slug");

        $this->put('/admin/prestations/ferronnerie', $this->service(['is_published' => '0']))->assertSessionHasNoErrors();

        foreach ($pages as $url) {
            $this->get($url)->assertOk()->assertDontSee('Ferronnerie')->assertDontSee('/prestations/ferronnerie')->assertDontSee('Portail visible');
        }
        $this->get("/realisations/$project->slug")->assertNotFound();
        $this->get('/realisations?categorie=ferronnerie')->assertNotFound();
    }

    public function test_order_and_search_texts_follow_the_administration(): void
    {
        $this->post('/admin/prestations', $this->service(['name' => 'Seconde', 'sort_order' => 2, 'seo_title' => 'Titre choisi', 'seo_description' => 'Description choisie']));
        $this->post('/admin/prestations', $this->service(['name' => 'Première', 'sort_order' => 1]));

        $this->get('/prestations')->assertSeeInOrder(['Première', 'Seconde']);
        $this->get('/prestations/seconde')->assertSee('<title>Titre choisi |', false)->assertSee('content="Description choisie"', false);
    }

    public function test_featured_content_comes_first_on_the_home_page(): void
    {
        $service = Service::factory()->create();
        $featured = Project::factory()->for($service)->create(['title' => 'Chantier choisi', 'is_featured' => true]);
        Project::factory(6)->for($service)->create();
        $product = Product::factory()->create(['name' => 'Article choisi', 'is_featured' => true]);
        Product::factory(4)->create(['product_category_id' => $product->product_category_id]);

        $this->get('/')->assertSee($featured->title)->assertSee('Article choisi');
        $featured->update(['is_featured' => false]);
        $this->get('/')->assertDontSee('Chantier choisi');
    }

    public function test_the_company_name_and_contact_details_are_used_everywhere(): void
    {
        $this->put('/admin/parametres', ['name' => 'Nouveau Nom', 'phone' => '+237 600 00 00 00', 'email' => 'contact@example.test', 'city' => 'Douala', 'area' => 'Littoral', 'about' => 'Notre histoire'])->assertSessionHasNoErrors();

        foreach (['/', '/prestations', '/materiaux', '/realisations', '/demander-un-devis', '/a-propos', '/mentions-legales'] as $url) {
            $this->get($url)->assertOk()->assertSee('Nouveau Nom')->assertDontSee('ALI METALU')->assertSee('tel:+237600000000')->assertSee('Douala')->assertDontSee('Yaoundé');
        }
        $this->get('/a-propos')->assertSee('Notre histoire');
    }

    public function test_the_site_stays_correct_when_every_optional_setting_is_empty(): void
    {
        $this->put('/admin/parametres', array_fill_keys(['slogan', 'description', 'phone', 'whatsapp', 'email', 'address', 'city', 'area', 'about', 'footer_text', 'legal_notice', 'facebook'], '') + ['name' => 'Nom Seul'])->assertSessionHasNoErrors();
        $project = Project::factory()->create();
        $product = Product::factory()->create();

        foreach (['/', '/a-propos', '/prestations', "/prestations/{$project->service->slug}", '/realisations', "/realisations/$project->slug", '/materiaux', "/materiaux/$product->slug", '/ma-liste', '/demander-un-devis', '/mentions-legales'] as $url) {
            $html = $this->get($url)->assertOk()->assertDontSee('Nous trouver')->assertDontSee('mailto:')->assertDontSee('content=""', false)->getContent();
            $this->assertDoesNotMatchRegularExpression('#<(h1|h2|h3|p|dt|dd|title)[^>]*>\s*</\1>#', $html, "Élément vide sur $url");
        }
    }

    public function test_hiding_a_family_removes_its_products_and_the_shop(): void
    {
        $product = Product::factory()->create(['name' => 'Seul article']);
        $category = $product->category;
        $this->get('/')->assertSee('Ma liste');

        $this->put("/admin/familles/$category->slug", ['name' => $category->name, 'sort_order' => 1, 'is_published' => '0'])->assertSessionHasNoErrors();

        $this->get('/')->assertDontSee('Ma liste')->assertDontSee('Seul article')->assertDontSee('/materiaux');
        $this->get("/materiaux/$product->slug")->assertNotFound();
        $this->assertSame(1, ProductCategory::count());
    }

    public function test_a_request_travels_from_the_public_form_to_the_dashboard(): void
    {
        $service = Service::factory()->create(['name' => 'Vitrerie']);
        $this->post('/demander-un-devis', ['full_name' => 'Personne Exemple', 'phone' => '600000000', 'city' => 'Kribi', 'service_id' => $service->id, 'description' => 'Une vitrine de trois mètres.', 'started_at' => Crypt::encryptString((string) now()->subMinute()->timestamp)])->assertSessionHas('quote_sent');
        $quote = QuoteRequest::sole();

        $this->get('/admin')->assertSee('Personne Exemple')->assertSee('à traiter');
        $this->delete("/admin/prestations/$service->slug");
        $this->get("/admin/demandes/$quote->id")->assertSee('Vitrerie')->assertSee('Une vitrine de trois mètres.');
        $this->put("/admin/demandes/$quote->id", ['status' => 'completed']);
        $this->get('/admin')->assertDontSee('<span class="sr-only"> à traiter', false);
    }
}
