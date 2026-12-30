<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Services\DemoContent;
use App\Services\ImageStorage;
use App\Services\QuoteAlert;
use App\Services\SettingsRepository;
use App\Support\Mailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class SettingsController extends Controller
{
    public function __construct(private readonly SettingsRepository $settings) {}

    public function edit(DemoContent $demo, QuoteAlert $alert): View
    {
        return view('admin.settings', ['company' => $this->settings->all(), 'hasDemo' => $demo->exists(), 'alertRecipient' => $alert->recipient(), 'mailReady' => Mailer::isConfigured()]);
    }

    public function update(SettingsRequest $request, ImageStorage $images): RedirectResponse
    {
        $values = $request->safe()->except(['logo_file', 'remove_logo', 'hero_file', 'remove_hero']);
        $created = $replaced = [];

        try {
            foreach (['logo' => 'logo', 'hero' => 'hero_image'] as $field => $key) {
                if ($file = $request->file("{$field}_file")) {
                    $values[$key] = $created[] = $images->store($file->getPathname(), 'site');
                } elseif ($request->boolean("remove_$field")) {
                    $values[$key] = null;
                } else {
                    continue;
                }

                $replaced[] = $this->settings->get($key);

                if ($key === 'hero_image') {
                    $values['hero_image_is_demo'] = null;
                }
            }

            $this->settings->set($values);
        } catch (Throwable $e) {
            array_map($images->delete(...), $created);

            throw $e;
        }

        array_map($images->delete(...), $replaced);

        return redirect()->route('admin.settings.edit')->with('status', 'Les paramètres sont enregistrés. Le site est à jour.');
    }

    public function testAlert(QuoteAlert $alert): RedirectResponse
    {
        $back = redirect()->to(route('admin.settings.edit'));

        return Mailer::isConfigured() && $alert->test()
            ? $back->with('status', "Email d'essai envoyé à {$alert->recipient()}. Regardez aussi dans les courriers indésirables.")
            : $back->with('error', "L'email d'essai n'a pas pu être envoyé. Vérifiez l'adresse, puis contactez la personne qui gère votre site.");
    }

    public function removeDemo(DemoContent $demo): RedirectResponse
    {
        $removed = $demo->remove();

        return redirect()->route('admin.settings.edit')->with('status', "Contenus d'exemple supprimés : {$removed['projects']} réalisations et {$removed['products']} articles.");
    }
}
