<?php

namespace App\Http\Controllers;

use App\Models\Element;
use Illuminate\Http\RedirectResponse;

class RedirectController extends Controller
{
    public function __invoke(int $element): RedirectResponse
    {
        // Sin el scope del tenant: la redirección es pública (también para
        // visitantes con sesión iniciada en otra cuenta).
        $element = Element::withoutGlobalScope('user')->findOrFail($element);

        $element->increment('clicks');

        return redirect()->away($element->url);
    }
}
