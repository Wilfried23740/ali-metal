<?php

namespace App\View\Composers;

use App\Enums\QuoteStatus;
use App\Models\QuoteRequest;
use Illuminate\View\View;

class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $view->with('newQuotes', QuoteRequest::query()->where('status', QuoteStatus::New)->count());
    }
}
