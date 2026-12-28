<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SavesImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use SavesImage;

    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::query()->ordered()->withCount('projects')->get()]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service(['sort_order' => Service::query()->max('sort_order') + 1])]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $this->saveWithImage(new Service, $request->fields(), $request, 'services');

        return redirect()->route('admin.services.index')->with('status', 'La prestation est créée.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', ['service' => $service]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $this->saveWithImage($service, $request->fields(), $request, 'services');

        return redirect()->route('admin.services.edit', $service)->with('status', 'Les modifications sont enregistrées.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->projects()->exists()) {
            return back()->with('error', 'Cette prestation contient des réalisations. Déplacez-les ou supprimez-les d\'abord, ou dépubliez la prestation.');
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('status', 'La prestation est supprimée.');
    }
}
