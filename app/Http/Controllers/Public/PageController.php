<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\DemoContent;
use App\Services\SettingsRepository;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly SettingsRepository $settings) {}

    public function about(): View
    {
        return view('public.about', [
            'company' => $this->settings->all(),
            'services' => Service::published()->ordered()->get(),
        ]);
    }

    public function legal(DemoContent $demo): View
    {
        return view('public.legal', ['company' => $this->settings->all(), 'hasIllustrations' => $demo->hasIllustrations()]);
    }
}
