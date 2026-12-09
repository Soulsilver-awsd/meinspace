<?php

namespace App\Http\Controllers;

use App\Enums\ElementType;
use App\Http\Requests\StoreElementRequest;
use App\Http\Requests\UpdateElementRequest;
use App\Models\Background;
use App\Models\Element;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ElementController extends Controller
{
    public function index(): View
    {
        return view('elements.index', [
            'user' => auth()->user(),
            'elements' => Element::query()->orderBy('position')->get(),
            'types' => ElementType::cases(),
            'backgrounds' => Background::query()->orderBy('name')->get(),
            'maxElements' => (int) config('meinspace.max_elements', 7),
        ]);
    }

    public function store(StoreElementRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Element::create([
            ...$validated,
            'position' => (int) (Element::query()->max('position') ?? -1) + 1,
        ]);

        return redirect()->route('elements.index')->with('status', 'element-created');
    }

    public function update(UpdateElementRequest $request, Element $element): RedirectResponse
    {
        $element->update($request->validated());

        return redirect()->route('elements.index')->with('status', 'element-updated');
    }

    /**
     * Persiste el orden arrastrado en el editor (positions 0..n-1).
     * Solo acepta elementos propios (scope global); ids ajenos → 422.
     */
    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $elements = Element::query()->whereIn('id', $validated['ids'])->get();

        abort_unless($elements->count() === count($validated['ids']), 422, 'Elementos inválidos.');

        $byId = $elements->keyBy('id');

        foreach ($validated['ids'] as $position => $id) {
            $byId[$id]->update(['position' => $position]);
        }

        return response()->json(['ok' => true]);
    }

    public function destroy(Element $element): RedirectResponse
    {
        abort_unless(auth()->user()->can('delete', $element), 404);

        $element->delete();

        return redirect()->route('elements.index')->with('status', 'element-deleted');
    }
}
