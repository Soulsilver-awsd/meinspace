<?php

namespace App\Http\Controllers;

use App\Enums\ElementType;
use App\Http\Requests\StoreElementRequest;
use App\Http\Requests\UpdateElementRequest;
use App\Models\Element;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ElementController extends Controller
{
    public function index(): View
    {
        return view('elements.index', [
            'elements' => Element::query()->orderBy('position')->get(),
            'types' => ElementType::cases(),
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

    public function destroy(Element $element): RedirectResponse
    {
        abort_unless(auth()->user()->can('delete', $element), 404);

        $element->delete();

        return redirect()->route('elements.index')->with('status', 'element-deleted');
    }
}
