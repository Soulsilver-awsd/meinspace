<?php

namespace App\Http\Controllers;

use App\Models\Element;
use Illuminate\View\View;

class StatsController extends Controller
{
    public function index(): View
    {
        $elements = Element::query()
            ->orderByDesc('clicks')
            ->orderBy('position')
            ->get();

        return view('stats.index', [
            'elements' => $elements,
            'totalClicks' => (int) $elements->sum('clicks'),
        ]);
    }
}
