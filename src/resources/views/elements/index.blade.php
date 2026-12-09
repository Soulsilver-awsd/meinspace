<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Mis elementos</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ __('Guardado.') }}</div>
            @endif

            <section class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold">Nuevo elemento <span class="text-sm font-normal text-gray-500">({{ $elements->count() }}/{{ $maxElements }})</span></h3>
                <form method="POST" action="{{ route('elements.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="type" class="text-sm font-medium">Tipo</label>
                        <select id="type" name="type" required class="mt-1 w-full rounded-md border-gray-300">
                            @foreach($types as $type)
                                <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                        @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="title" class="text-sm font-medium">Título <span class="text-gray-400">(solo genérico)</span></label>
                        <input id="title" name="title" value="{{ old('title') }}" maxlength="80" class="mt-1 w-full rounded-md border-gray-300">
                        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="url" class="text-sm font-medium">URL</label>
                        <input id="url" name="url" value="{{ old('url') }}" required maxlength="2048" placeholder="https://… o mailto:alguien@ejemplo.com" class="mt-1 w-full rounded-md border-gray-300">
                        @error('url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Agregar</button>
                    </div>
                </form>
            </section>

            @foreach($elements as $element)
                <section class="rounded-lg bg-white p-6 shadow">
                    <form method="POST" action="{{ route('elements.update', $element) }}" class="grid gap-3 sm:grid-cols-2">
                        @csrf @method('PUT')
                        <div>
                            <label class="text-sm font-medium">Tipo</label>
                            <select name="type" required class="mt-1 w-full rounded-md border-gray-300">
                                @foreach($types as $type)
                                    <option value="{{ $type->value }}" @selected($element->type === $type)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-medium">Título</label>
                            <input name="title" value="{{ $element->title }}" maxlength="80" class="mt-1 w-full rounded-md border-gray-300">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-sm font-medium">URL</label>
                            <input name="url" value="{{ $element->url }}" required maxlength="2048" class="mt-1 w-full rounded-md border-gray-300">
                        </div>
                        <div class="flex items-center gap-3 sm:col-span-2">
                            <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Guardar</button>
                            <span class="text-sm text-gray-500">{{ $element->clicks }} clics</span>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('elements.destroy', $element) }}" class="mt-3" onsubmit="return confirm('¿Borrar este elemento?')">
                        @csrf @method('DELETE')
                        <button class="text-sm font-medium text-red-600 hover:text-red-800">Borrar</button>
                    </form>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
