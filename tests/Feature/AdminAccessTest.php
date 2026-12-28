<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProjectImage;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route as Router;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @return list<array{string, string}> Méthode et URL de toutes les routes d'administration. */
    private function adminRoutes(): array
    {
        $image = ProjectImage::factory()->create();
        $product = Product::factory()->create();
        $quote = QuoteRequest::factory()->create();
        $values = ['{service}' => $image->project->service->slug, '{project}' => $image->project->slug, '{image}' => $image->id, '{product}' => $product->slug, '{category}' => $product->category->slug, '{quote}' => $quote->id];

        return collect(Router::getRoutes()->getRoutes())->filter(fn (Route $route) => str_starts_with((string) $route->getName(), 'admin.'))
            ->map(fn (Route $route) => [$route->methods()[0], strtr($route->uri(), $values)])->values()->all();
    }

    public function test_every_admin_route_refuses_visitors_and_ordinary_accounts(): void
    {
        $routes = $this->adminRoutes();
        $this->assertGreaterThan(35, count($routes));

        foreach ($routes as [$method, $url]) {
            $this->assertStringNotContainsString('{', $url);
            $this->call($method, $url)->assertRedirect(route('login'));
        }

        $this->actingAs(User::factory()->create()->fresh());

        foreach ($routes as [$method, $url]) {
            $this->assertSame(403, $this->call($method, $url)->status(), "$method $url");
        }

        $this->assertDatabaseCount('quote_requests', 1);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_every_admin_page_opens_for_an_administrator(): void
    {
        $routes = $this->adminRoutes();
        $this->actingAs(User::factory()->admin()->create());

        foreach ($routes as [$method, $url]) {
            if ($method === 'GET' && ! str_ends_with($url, '/fichier')) {
                $this->assertSame(200, $this->get($url)->status(), $url);
            }
        }

        $this->assertStringContainsString('no-store', $this->get('/admin')->headers->get('Cache-Control'));
    }

    public function test_an_administrator_logs_in_and_out(): void
    {
        $user = User::factory()->admin()->create(['password' => 'MotDePasse2026']);

        $this->get('/admin/connexion')->assertOk()->assertDontSee('Mot de passe oublié');
        $this->post('/admin/connexion', ['email' => $user->email, 'password' => 'MotDePasse2026'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->get('/admin/connexion')->assertRedirect('/admin');
        $this->post('/admin/deconnexion')->assertRedirect('/admin/connexion');
        $this->assertGuest();
    }

    public function test_wrong_credentials_and_ordinary_accounts_get_the_same_answer(): void
    {
        $user = User::factory()->create(['password' => 'MotDePasse2026']);

        foreach ([[$user->email, 'MotDePasse2026'], ['inconnu@example.test', 'x']] as [$email, $password]) {
            $this->post('/admin/connexion', ['email' => $email, 'password' => $password])->assertSessionHasErrors(['email' => __('auth.failed')]);
        }

        $this->assertGuest();
    }

    public function test_login_is_blocked_after_five_failures(): void
    {
        $user = User::factory()->admin()->create(['password' => 'MotDePasse2026']);

        foreach (range(1, 5) as $i) {
            $this->post('/admin/connexion', ['email' => $user->email, 'password' => 'faux']);
        }

        $this->post('/admin/connexion', ['email' => $user->email, 'password' => 'MotDePasse2026'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(6)->minutes();
        $this->post('/admin/connexion', ['email' => $user->email, 'password' => 'MotDePasse2026'])->assertRedirect('/admin');
    }

    public function test_password_reset_needs_a_configured_mailer(): void
    {
        config(['mail.default' => 'log']);
        $this->get('/admin/mot-de-passe-oublie')->assertNotFound();
        $this->post('/admin/mot-de-passe-oublie', ['email' => 'a@example.test'])->assertNotFound();

        config(['mail.default' => 'smtp']);
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();

        foreach ([$admin->email, $other->email, 'inconnu@example.test'] as $email) {
            $this->post('/admin/mot-de-passe-oublie', ['email' => $email])->assertSessionHas('status', __('passwords.sent'));
        }

        Notification::assertNotSentTo($other, ResetPassword::class);
        Notification::assertSentTo($admin, ResetPassword::class, function (ResetPassword $mail) use ($admin) {
            $this->assertStringContainsString('Réinitialisation', $mail->toMail($admin)->subject);
            $this->get("/admin/reinitialisation/$mail->token")->assertOk();
            $this->post('/admin/reinitialisation', ['token' => $mail->token, 'email' => $admin->email, 'password' => 'court', 'password_confirmation' => 'court'])->assertSessionHasErrors('password');
            $this->post('/admin/reinitialisation', ['token' => $mail->token, 'email' => $admin->email, 'password' => 'NouveauPasse2027', 'password_confirmation' => 'NouveauPasse2027'])->assertRedirect('/admin/connexion');

            return true;
        });
        $this->assertTrue(Hash::check('NouveauPasse2027', $admin->fresh()->password));
    }

    public function test_the_command_creates_an_administrator_with_a_strong_password_only(): void
    {
        $ask = fn (string $password) => $this->artisan('ali:create-admin')->expectsQuestion('Email', 'Admin@Example.test')->expectsQuestion('Nom', 'Admin')
            ->expectsQuestion('Mot de passe', $password)->expectsQuestion('Confirmez le mot de passe', $password);

        $ask('motdepasse')->assertFailed()->execute();
        $this->assertDatabaseCount('users', 0);

        $ask('MotDePasse2026')->assertSuccessful()->execute();
        $user = User::sole();
        $this->assertTrue($user->is_admin && $user->email === 'admin@example.test' && Hash::check('MotDePasse2026', $user->password));
    }

    public function test_an_administrator_changes_the_password(): void
    {
        $user = User::factory()->admin()->create(['password' => 'MotDePasse2026']);
        $new = ['password' => 'NouveauPasse2027', 'password_confirmation' => 'NouveauPasse2027'];

        $this->actingAs($user)->put('/admin/compte', ['current_password' => 'faux'] + $new)->assertSessionHasErrors('current_password');
        $this->put('/admin/compte', ['current_password' => 'MotDePasse2026'] + $new)->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('NouveauPasse2027', $user->fresh()->password));
        $this->get('/admin')->assertOk();
    }
}
