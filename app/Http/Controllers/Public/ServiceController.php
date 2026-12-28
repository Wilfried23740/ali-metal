<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('public.services.index', ['services' => Service::published()->ordered()->get()]);
    }

    public function show(string $slug): View
    {
        $service = Service::published()->where('slug', $slug)->firstOrFail();

        return view('public.services.show', [
            'service' => $service,
            'products' => $service->products()->published()->orderByDesc('is_featured')->ordered()->limit(4)->get(),
            'projects' => $service->projects()->published()->with(['cover', 'service'])->latestFirst()->limit(3)->get(),
        ]);
    }
}
