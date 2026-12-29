<?php

namespace Tests\Feature;

use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class QuoteFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    private function data(array $changes = []): array
    {
        return $changes + [
            'full_name' => 'Personne Exemple',
            'phone' => '+237 600 00 00 00',
            'email' => '',
            'city' => 'Bafoussam',
            'service_id' => Service::first()?->id ?? Service::factory()->create()->id,
            'description' => 'Deux fenêtres de 120 par 100 cm.',
            'started_at' => Crypt::encryptString((string) now()->subMinute()->timestamp),
        ];
    }

    public function test_a_request_is_saved_and_confirmed(): void
    {
        $this->post('/demander-un-devis', $this->data(['attachment' => UploadedFile::fake()->image('plan de façade.jpg', 300, 200)]))
            ->assertRedirect(route('quote').'#devis')->assertSessionHasNoErrors();

        $quote = QuoteRequest::sole();
        $this->assertSame('new', $quote->status->value);
        $this->assertSame(Service::first()->name, $quote->service_name);
        $this->assertNull($quote->email);
        $this->assertSame('plan de façade.jpg', $quote->attachment_name);
        $this->assertStringNotContainsString('plan', $quote->attachment_path);
        Storage::disk('local')->assertExists($quote->attachment_path);
        $this->assertSame([], Storage::disk('public')->allFiles());

        $this->get('/demander-un-devis')->assertSee('Votre demande est envoyée')->assertSee($quote->reference);
    }

    public static function invalidData(): array
    {
        return [
            'nom manquant' => [['full_name' => ''], 'full_name'],
            'téléphone invalide' => [['phone' => 'abc'], 'phone'],
            'email invalide' => [['email' => 'pas-un-email'], 'email'],
            'ville manquante' => [['city' => ''], 'city'],
            'prestation inconnue' => [['service_id' => 999999], 'service_id'],
            'description trop courte' => [['description' => 'court'], 'description'],
            'tableau au lieu de texte' => [['description' => ['x']], 'description'],
            'heure en tableau' => [['started_at' => ['x']], 'form'],
            'envoi trop rapide' => [['started_at' => ''], 'form'],
        ];
    }

    #[DataProvider('invalidData')]
    public function test_invalid_data_is_rejected(array $changes, string $field): void
    {
        $this->post('/demander-un-devis', $this->data($changes))->assertRedirect(route('quote').'#devis')->assertSessionHasErrors($field);
        $this->assertDatabaseCount('quote_requests', 0);
        $this->get('/demander-un-devis')->assertOk();
    }

    /** Les faux fichiers de Laravel déduisent leur type du nom : celui-ci est analysé comme en conditions réelles. */
    private function realFile(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'ali');
        file_put_contents($path, $content);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }

    public function test_dangerous_or_heavy_files_are_rejected(): void
    {
        $php = '<?php system($_GET["c"]);';
        $png = UploadedFile::fake()->image('x.png', 10, 10);
        $files = [
            UploadedFile::fake()->createWithContent('shell.php', $php),
            $this->realFile('photo.jpg', $php),
            UploadedFile::fake()->createWithContent('dessin.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            UploadedFile::fake()->createWithContent('image.php', file_get_contents($png->path())),
            UploadedFile::fake()->create('plan.pdf', 5200, 'application/pdf'),
        ];

        foreach ($files as $file) {
            $this->post('/demander-un-devis', $this->data(['attachment' => $file]))->assertSessionHasErrors('attachment');
            $this->travel(2)->minutes();
        }

        $this->assertDatabaseCount('quote_requests', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_a_robot_gets_a_confirmation_but_nothing_is_saved(): void
    {
        $this->post('/demander-un-devis', $this->data(['website' => 'https://spam.test']))->assertSessionHas('quote_sent');
        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_repeated_requests_are_limited_without_losing_the_text(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/demander-un-devis', $this->data())->assertSessionHas('quote_sent');
        }

        $this->followingRedirects()->post('/demander-un-devis', $this->data(['city' => 'Kribi']))
            ->assertOk()->assertSee('Trop de demandes')->assertSee('Kribi');
        $this->assertDatabaseCount('quote_requests', 5);
    }

    public function test_the_service_is_preselected_from_the_link(): void
    {
        $service = Service::factory()->create();

        $this->get("/demander-un-devis?prestation=$service->slug")->assertSee('value="'.$service->id.'" selected', false);
        $this->get('/demander-un-devis?prestation[]=x')->assertOk();
    }
}
