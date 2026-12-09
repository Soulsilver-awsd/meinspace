<?php

namespace App\Http\Controllers;

use App\Models\Element;
use Illuminate\Http\RedirectResponse;

class RedirectController extends Controller
{
    public function __invoke(int $element): RedirectResponse
    {
        // Without the tenant scope: redirects are public (also for
        // visitors signed in to a different account).
        $element = Element::withoutGlobalScope('user')->findOrFail($element);

        $element->increment('clicks');

        return redirect()->away($element->url);
    }
}
