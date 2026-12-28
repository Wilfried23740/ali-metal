<?php

namespace Tests\Feature;

use App\Support\Picture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ComponentsTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['/_design', 'Planche de style'])]
    #[TestWith(['/_design/admin', 'Demandes de devis'])]
    #[TestWith(['/_design/connexion', 'Se connecter'])]
    public function test_design_pages_render(string $url, string $text): void
    {
        $this->get($url)->assertOk()->assertSee($text)->assertSee('noindex', false);
    }

    public function test_whatsapp_button_is_hidden_without_a_number(): void
    {
        $this->blade('<x-public.whatsapp-button/>')->assertDontSee('<a', false);
        $this->blade('<x-public.whatsapp-button href="https://example.test"/>')->assertSee('https://example.test');
    }

    public function test_footer_hides_missing_contact_details(): void
    {
        $this->blade('<x-public.footer/>')->assertDontSee('Nous trouver')->assertDontSee('tel:')->assertDontSee('mailto:');
    }

    public function test_demo_images_are_labelled_for_visitors(): void
    {
        $this->blade('<x-public.media :picture="$p" demo/>', ['p' => Picture::from('a_1200x900')])->assertSee('Illustration');
        $this->blade('<x-public.media :picture="$p"/>', ['p' => Picture::from('a_1200x900')])->assertDontSee('Illustration');
    }

    public function test_field_links_its_error_and_escapes_values(): void
    {
        $errors = (new ViewErrorBag)->put('default', new MessageBag(['city' => 'Ville obligatoire']));

        $this->withViewErrors(['city' => 'Ville obligatoire'])
            ->blade('<x-ui.field name="city" label="Ville" value="<script>"/>', ['errors' => $errors])
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('id="field-city-error"', false)
            ->assertDontSee('<script>', false);
    }
}
