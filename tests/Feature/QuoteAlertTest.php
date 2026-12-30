<?php

namespace Tests\Feature;

use App\Mail\NewQuoteAlert;
use App\Mail\TestAlert;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use App\Services\MaterialList;
use App\Services\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class QuoteAlertTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $changes = []): array
    {
        return $changes + [
            'full_name' => 'Personne Exemple', 'phone' => '+237 600 00 00 00', 'email' => 'client@example.com', 'city' => 'Douala',
            'service_id' => Service::first()?->id ?? Service::factory()->create(['name' => 'Ferronnerie'])->id,
            'description' => 'Un portail <b>coulissant</b> de 4 mètres.',
            'started_at' => Crypt::encryptString((string) now()->subMinute()->timestamp),
        ];
    }

    private function settings(array $values): void
    {
        app(SettingsRepository::class)->set($values);
    }

    public function test_a_quote_request_alerts_the_private_address(): void
    {
        Mail::fake();
        $this->settings(['email' => 'public@example.com', 'alert_email' => 'alerte@example.com']);
        $this->post('/demander-un-devis', $this->data())->assertSessionHasNoErrors();

        Mail::assertSentCount(1);
        Mail::assertSent(NewQuoteAlert::class, function (NewQuoteAlert $mail): bool {
            $mail->assertHasSubject('Nouvelle demande de devis : Personne Exemple, Douala');
            $mail->assertHasReplyTo('client@example.com');
            $mail->assertSeeInHtml('Ferronnerie');
            $mail->assertSeeInHtml(route('admin.quotes.show', QuoteRequest::sole()));
            // Le texte du visiteur n'est jamais interprété.
            $mail->assertDontSeeInHtml('<b>coulissant</b>', false);

            return $mail->hasTo('alerte@example.com') && ! $mail->hasTo('public@example.com');
        });
        $this->get('/demander-un-devis')->assertDontSee('alerte@example.com');
    }

    public function test_a_material_list_alerts_the_public_address_by_default(): void
    {
        Mail::fake();
        $this->settings(['email' => 'public@example.com']);
        $product = Product::factory()->create(['name' => 'Roulette', 'price' => 1000]);
        $this->withCookie(MaterialList::COOKIE, json_encode([$product->id => 3]))->post('/ma-liste', $this->data(['email' => '']))->assertSessionHas('quote_sent');

        Mail::assertSent(NewQuoteAlert::class, function (NewQuoteAlert $mail): bool {
            $mail->assertSeeInHtml('Roulette : 3');
            $mail->assertSeeInHtml("3\u{202F}000");

            return $mail->hasTo('public@example.com') && $mail->hasSubject('Nouvelle liste de matériaux : Personne Exemple, Douala') && $mail->envelope()->replyTo === [];
        });
    }

    public function test_nothing_is_sent_without_an_address_or_for_a_robot(): void
    {
        Mail::fake();
        $this->post('/demander-un-devis', $this->data())->assertSessionHasNoErrors();
        $this->settings(['alert_email' => 'alerte@example.com']);
        $this->post('/demander-un-devis', $this->data(['website' => 'spam']));

        Mail::assertNothingSent();
        $this->assertDatabaseCount('quote_requests', 1);
    }

    public function test_a_failed_alert_never_loses_the_request(): void
    {
        $this->settings(['alert_email' => 'alerte@example.com']);
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('serveur injoignable'));

        $this->post('/demander-un-devis', $this->data())->assertRedirect(route('quote').'#devis')->assertSessionHas('quote_sent');
        $this->assertDatabaseCount('quote_requests', 1);
    }

    public function test_an_administrator_can_try_the_alerts(): void
    {
        $this->post('/admin/parametres/essai-alerte')->assertRedirect('/admin/connexion');
        $this->actingAs(User::factory()->create()->fresh())->post('/admin/parametres/essai-alerte')->assertForbidden();

        $this->actingAs(User::factory()->admin()->create());
        $this->get('/admin/parametres')->assertSee('pas encore activé');
        config(['mail.default' => 'smtp']);
        Mail::fake();
        $this->get('/admin/parametres')->assertDontSee('Envoyer un email');
        $this->post('/admin/parametres/essai-alerte')->assertSessionHas('error');

        $this->put('/admin/parametres', ['name' => 'ALI METALU', 'alert_email' => 'pas-un-email'])->assertSessionHasErrors('alert_email');
        $this->put('/admin/parametres', ['name' => 'ALI METALU', 'alert_email' => 'alerte@example.com'])->assertSessionHasNoErrors();
        $this->get('/admin/parametres')->assertSee('Envoyer un email');
        $this->post('/admin/parametres/essai-alerte')->assertSessionHas('status');
        Mail::assertSent(TestAlert::class, fn (TestAlert $mail) => $mail->hasTo('alerte@example.com') && str_contains($mail->render(), 'Les alertes fonctionnent'));
    }
}
