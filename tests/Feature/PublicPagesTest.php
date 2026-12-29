<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Providers\AppServiceProvider;
use App\Services\ImageStorage;
use App\Services\SettingsRepository;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_page_works_with_demo_content(): void
    {
        // La conversion réelle des images est couverte par SeederTest et ImageStorageTest.
        $this->mock(ImageStorage::class, function ($mock): void {
            $mock->shouldReceive('store')->andReturn('demo/image_1200x900');
            $mock->shouldReceive('deleteAfterCommit');
        });
        $this->seed(DatabaseSeeder::class);
        $urls = ['/', '/a-propos', '/prestations', '/realisations', '/realisations?categorie=ferronnerie', '/demander-un-devis?prestation=ferronnerie', '/mentions-legales', '/materiaux', '/ma-liste'];
        $urls = [...$urls, ...Service::pluck('slug')->map(fn ($s) => "/prestations/$s"), ...Project::pluck('slug')->map(fn ($s) => "/realisations/$s")];

        foreach ($urls as $url) {
            $response = $this->get($url)->assertOk();
            $response->assertDontSee('Illustration');
            $this->assertSame(1, substr_count($response->getContent(), '<h1'), "Un seul titre principal attendu sur $url");
        }

        $this->get('/')->assertSee('Portail coulissant et portillon');
    }

    public function test_the_opening_plays_once_per_visit_and_only_over_a_photo(): void
    {
        $this->get('/')->assertDontSee('data-doors', false);
        $this->flushSession();
        app(SettingsRepository::class)->set(['hero_image' => 'site/accueil_1200x900']);

        $this->get('/')->assertSee('data-doors', false);
        $this->get('/')->assertDontSee('data-doors', false);
    }

    #[TestWith([1, 'Nos prestations'])]
    #[TestWith([3, "Trois métiers, un\u{a0}seul interlocuteur"])]
    public function test_the_trades_title_follows_the_number_of_services(int $count, string $title): void
    {
        Service::factory($count)->create();

        $this->get('/')->assertSee($title)->assertSee('Voir la prestation');
    }

    public function test_the_mobile_contact_bar_stays_off_the_form_pages(): void
    {
        $this->get('/')->assertSee('data-action-bar', false);
        $this->get('/demander-un-devis')->assertDontSee('data-action-bar', false);
        $this->get('/ma-liste')->assertDontSee('data-action-bar', false);
    }

    #[TestWith(['/'])]
    #[TestWith(['/a-propos'])]
    #[TestWith(['/prestations'])]
    #[TestWith(['/realisations'])]
    #[TestWith(['/materiaux'])]
    #[TestWith(['/ma-liste'])]
    #[TestWith(['/demander-un-devis'])]
    #[TestWith(['/mentions-legales'])]
    public function test_pages_work_with_an_empty_database(string $url): void
    {
        $this->get($url)->assertOk()->assertDontSee('wa.me')->assertDontSee('tel:')->assertDontSee('mailto:');
    }

    public function test_drafts_are_not_reachable(): void
    {
        $service = Service::factory()->draft()->create();
        $project = Project::factory()->draft()->create();
        $hidden = Project::factory()->for($service)->create();

        $this->get("/prestations/$service->slug")->assertNotFound();
        $this->get("/realisations?categorie=$service->slug")->assertNotFound();
        $this->get("/realisations/$project->slug")->assertNotFound();
        $this->get("/realisations/$hidden->slug")->assertNotFound();
        $this->get('/realisations?categorie[]=x')->assertNotFound();
        $this->get('/realisations')->assertDontSee($project->title)->assertDontSee($hidden->title);
        $this->get('/inexistant')->assertNotFound()->assertSee('Page introuvable');
    }

    public function test_portfolio_filters_and_similar_projects(): void
    {
        [$a, $b] = Service::factory(2)->create();
        [$first, $second] = Project::factory(2)->for($a)->create();
        $other = Project::factory()->for($b)->create();

        $this->get("/realisations?categorie=$a->slug")->assertSee($first->title)->assertSee($second->title)->assertDontSee($other->title);
        $this->get("/realisations/$first->slug")->assertSee($second->title)->assertDontSee($other->title);
    }

    public function test_portfolio_pagination_keeps_the_filter(): void
    {
        $service = Service::factory()->create();
        Project::factory(13)->for($service)->create();

        $this->get("/realisations?categorie=$service->slug")->assertSee('Page 1 sur 2')->assertSee("categorie=$service->slug&amp;page=2", false);
        $this->get("/realisations?categorie=$service->slug&page=2")->assertOk()->assertSee('Page 2 sur 2');
    }

    public function test_contact_details_appear_once_configured(): void
    {
        app(SettingsRepository::class)->set(['phone' => '+237 600 00 00 00', 'whatsapp' => '600000000', 'email' => 'contact@example.test']);

        $this->get('/')->assertSee('https://wa.me/237600000000', false)->assertSee('tel:+237600000000', false);
        $this->get('/demander-un-devis')->assertSee('mailto:contact@example.test', false);
    }

    public function test_administered_text_is_escaped(): void
    {
        $service = Service::factory()->create(['name' => '</script><script>alert(1)</script>', 'description' => '<img src=x onerror=alert(1)>', 'works' => ['<b>x</b>']]);

        $this->get("/prestations/$service->slug")->assertOk()
            ->assertDontSee('<script>alert(1)', false)->assertDontSee('<img src=x', false)->assertDontSee('<b>x</b>', false);
    }

    public function test_the_contact_page_is_merged_into_the_quote_page(): void
    {
        $this->get('/contact')->assertRedirect('/demander-un-devis')->assertStatus(301);
        $this->get('/')->assertDontSee('>Contact</a>', false);
        $this->get('/demander-un-devis')->assertSee('id="coordonnees"', false)->assertSee('Nos coordonnées');
    }

    public function test_seo_tags_are_specific_and_demo_projects_are_excluded(): void
    {
        $service = Service::factory()->create(['seo_title' => 'Titre choisi', 'seo_description' => 'Description choisie']);
        $real = Project::factory()->for($service)->create();
        ProjectImage::factory()->for($real)->create();
        $demo = Project::factory()->for($service)->create(['is_demo' => true]);

        $this->get("/prestations/$service->slug")->assertSee('<title>Titre choisi | ALI METALU</title>', false)->assertSee('content="Description choisie"', false)
            ->assertSee('rel="canonical"', false)->assertSee('BreadcrumbList');
        $this->get("/realisations/$real->slug")->assertDontSee('noindex')->assertSee('og:image');
        $this->get("/realisations/$demo->slug")->assertSee('noindex');
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')
            ->assertSee($real->slug)->assertSee($service->slug)->assertDontSee("/realisations/$demo->slug<", false);
        $this->assertNotFalse(simplexml_load_string($this->get('/sitemap.xml')->getContent()));
    }

    public function test_structured_data_is_valid_json_without_invented_contacts(): void
    {
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $this->get('/')->getContent(), $match);
        $data = json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('HomeAndConstructionBusiness', $data['@type']);
        $this->assertArrayNotHasKey('telephone', $data);
        $this->assertArrayNotHasKey('email', $data);
    }

    public function test_robots_block_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertSee("Disallow: /\n", false)->assertDontSee('Sitemap');
        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertSee('Disallow: /admin')->assertSee('/sitemap.xml');
    }

    public function test_a_demonstration_site_is_hidden_from_search_engines(): void
    {
        $this->app['env'] = 'production';
        $this->get('/')->assertOk()->assertHeaderMissing('X-Robots-Tag');

        config(['app.search_hidden' => true]);
        $this->get('/')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/robots.txt')->assertSee('Disallow: /admin')->assertDontSee('Sitemap')->assertDontSee("Disallow: /\n", false);
    }

    public function test_links_stay_secure_when_encryption_ends_before_php(): void
    {
        config(['app.url' => 'https://exemple-site.test']);
        $this->app['env'] = 'production';
        (new AppServiceProvider($this->app))->boot();

        try {
            $response = $this->get('http://exemple-site.test/');
        } finally {
            // Réglage global de Symfony : il gênerait les tests suivants.
            Request::setTrustedHosts([]);
        }

        $response->assertOk()->assertHeader('Strict-Transport-Security')->assertSee('href="https://exemple-site.test', false)->assertDontSee('"http://exemple-site.test', false);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
