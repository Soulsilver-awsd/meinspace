<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Editor de mi página</h2>
            @if($user->slug)
                <a href="{{ url('/'.$user->slug) }}" target="_blank" class="rounded-full bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Ver mi página ↗</a>
            @endif
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800 dark:bg-green-900/40 dark:text-green-200">{{ __('Guardado.') }}</div>
            @endif

            {{-- Datos básicos de la página --}}
            <section class="rounded-2xl bg-white p-6 shadow dark:bg-neutral-900">
                <h3 class="font-semibold">Tu página</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Esto es lo que se ve en <span class="font-medium">/{{ $user->slug ?? 'tu-slug' }}</span></p>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="name" value="{{ $user->name }}">
                    <input type="hidden" name="email" value="{{ $user->email }}">

                    <div>
                        <label for="editor-slug" class="text-sm font-medium">Tu enlace</label>
                        <div class="mt-1 flex items-center">
                            <span class="rounded-l-md border border-r-0 border-gray-300 bg-gray-50 px-2 py-2 text-sm text-gray-500 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-400">/</span>
                            <input id="editor-slug" name="slug" value="{{ old('slug', $user->slug) }}" required minlength="3" maxlength="30" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" class="w-full rounded-r-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">
                        </div>
                        @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="editor-background" class="text-sm font-medium">Fondo</label>
                        <select id="editor-background" name="background_id" class="mt-1 w-full rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">
                            <option value="">Sin fondo (neutro)</option>
                            @foreach($backgrounds as $background)
                                <option value="{{ $background->id }}" @selected((int) old('background_id', $user->background_id) === $background->id)>{{ $background->name }}</option>
                            @endforeach
                        </select>
                        @error('background_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="editor-bio" class="text-sm font-medium">Bio <span class="text-gray-400">(máx. 280)</span></label>
                        <textarea id="editor-bio" name="bio" rows="2" maxlength="280" class="mt-1 w-full rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-4 sm:col-span-2">
                        @if($user->avatar_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('meinspace.avatar_disk', 'avatars'))->url($user->avatar_path) }}" alt="" class="h-14 w-14 rounded-full object-cover">
                        @endif
                        <div>
                            <label for="editor-avatar" class="text-sm font-medium">Foto de perfil</label>
                            <input id="editor-avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1 block text-sm">
                            @error('avatar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <button class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Guardar datos</button>
                    </div>
                </form>
            </section>

            {{-- Alta de elemento con selector de red en modal --}}
            <section class="rounded-2xl bg-white p-6 shadow dark:bg-neutral-900">
                <h3 class="font-semibold">Agregar elemento <span class="text-sm font-normal text-gray-500 dark:text-gray-400">({{ $elements->count() }}/{{ $maxElements }})</span></h3>

                <form method="POST" action="{{ route('elements.store') }}" class="mt-4 grid gap-3">
                    @csrf
                    <input type="hidden" id="element-type" name="type" value="{{ old('type', 'github') }}" required>

                    <div>
                        <span class="text-sm font-medium">Red o tipo</span>
                        <button type="button" id="open-network-modal"
                                class="mt-1 flex w-full items-center justify-between rounded-md border border-gray-300 px-3 py-2.5 text-left hover:bg-gray-50 dark:border-neutral-700 dark:hover:bg-neutral-800">
                            <span class="flex items-center gap-3">
                                <img id="selected-network-icon" src="{{ asset('images/icons/github.svg') }}" alt="" class="h-6 w-6">
                                <span id="selected-network-label" class="font-medium">GitHub</span>
                            </span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Cambiar ▾</span>
                        </button>
                        @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="element-title" class="text-sm font-medium">Título <span class="text-gray-400">(solo para “Genérico”)</span></label>
                        <input id="element-title" name="title" value="{{ old('title') }}" maxlength="80" class="mt-1 w-full rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">
                        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="element-url" class="text-sm font-medium">URL</label>
                        <input id="element-url" name="url" value="{{ old('url') }}" required maxlength="2048" placeholder="https://…" class="mt-1 w-full rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">
                        @error('url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <button class="rounded-full bg-neutral-900 px-5 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Agregar elemento</button>
                    </div>
                </form>
            </section>

            {{-- Lista sortable --}}
            <section>
                <div class="flex items-baseline justify-between">
                    <h3 class="font-semibold">Mis elementos</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Arrastrá para reordenar · se guarda solo</p>
                </div>

                <div id="elements-list" data-reorder-url="{{ route('elements.reorder') }}" class="mt-3 space-y-3">
                    @foreach($elements as $element)
                        <article draggable="true" data-element-id="{{ $element->id }}"
                                 class="rounded-2xl bg-white p-4 shadow dark:bg-neutral-900 element-item">
                            <div class="flex items-center gap-3">
                                <span class="cursor-grab select-none text-xl text-gray-400" title="Arrastrar">⠿</span>
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-neutral-100 text-sm font-semibold dark:bg-neutral-800" data-order-label>{{ $loop->iteration }}</span>
                                <img src="{{ asset($element->type->icon()) }}" alt="" class="h-7 w-7 shrink-0">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium">{{ $element->displayTitle() }}</p>
                                    <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ $element->url }} · {{ $element->clicks }} clics</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('elements.update', $element) }}" class="mt-3 grid gap-2 sm:grid-cols-[160px_1fr_1fr_auto]">
                                @csrf @method('PUT')
                                <select name="type" required class="rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">
                                    @foreach($types as $type)
                                        <option value="{{ $type->value }}" @selected($element->type === $type)>{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                                <input name="title" value="{{ $element->title }}" maxlength="80" placeholder="Título (genérico)" class="rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">
                                <input name="url" value="{{ $element->url }}" required maxlength="2048" class="rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-gray-100">
                                <button class="rounded-md bg-neutral-900 px-3 py-2 text-sm text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Guardar</button>
                            </form>

                            <form method="POST" action="{{ route('elements.destroy', $element) }}" class="mt-2" onsubmit="return confirm('¿Borrar este elemento?')">
                                @csrf @method('DELETE')
                                <button class="text-sm font-medium text-red-600 hover:text-red-800">Borrar</button>
                            </form>
                        </article>
                    @endforeach
                </div>

                @empty($elements)
                    <p class="mt-3 rounded-2xl border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500 dark:border-neutral-700 dark:text-gray-400">Todavía no tenés elementos. Agregá el primero arriba.</p>
                @endempty
            </section>
        </div>
    </div>

    {{-- Modal plegable de redes --}}
    <div id="network-modal" class="fixed inset-0 z-50 hidden items-end justify-center bg-black/50 p-4 sm:items-center" role="dialog" aria-modal="true" aria-label="Elegir red social">
        <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl dark:bg-neutral-900">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold">Elegir red social</h3>
                <button type="button" id="close-network-modal" class="rounded-full p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-neutral-800" aria-label="Cerrar">✕</button>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach($types as $type)
                    <button type="button"
                            class="network-option flex flex-col items-center gap-2 rounded-2xl border border-gray-200 p-4 hover:border-neutral-900 hover:bg-gray-50 dark:border-neutral-700 dark:hover:border-white dark:hover:bg-neutral-800"
                            data-type="{{ $type->value }}"
                            data-label="{{ $type->label() }}"
                            data-icon="{{ asset($type->icon()) }}">
                        <img src="{{ asset($type->icon()) }}" alt="" class="h-9 w-9">
                        <span class="text-sm font-medium">{{ $type->label() }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        // ---------- Modal de redes ----------
        const modal = document.getElementById('network-modal');
        const typeInput = document.getElementById('element-type');
        const titleInput = document.getElementById('element-title');
        const urlInput = document.getElementById('element-url');

        function syncTypeFields() {
            const isGeneric = typeInput.value === 'generic';
            const isEmail = typeInput.value === 'email';
            titleInput.required = isGeneric;
            urlInput.placeholder = isEmail ? 'mailto:tu@correo.com' : 'https://…';
        }

        document.getElementById('open-network-modal').addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('close-network-modal').addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

        document.querySelectorAll('.network-option').forEach((button) => {
            button.addEventListener('click', () => {
                typeInput.value = button.dataset.type;
                document.getElementById('selected-network-label').textContent = button.dataset.label;
                document.getElementById('selected-network-icon').src = button.dataset.icon;
                syncTypeFields();
                closeModal();
            });
        });
        syncTypeFields();

        // ---------- Orden sortable (drag & drop → PATCH elements.reorder) ----------
        const list = document.getElementById('elements-list');
        let dragged = null;

        function refreshLabels() {
            list.querySelectorAll('.element-item').forEach((item, index) => {
                item.querySelector('[data-order-label]').textContent = index + 1;
            });
        }

        list.querySelectorAll('.element-item').forEach((item) => {
            item.addEventListener('dragstart', () => { dragged = item; item.classList.add('opacity-50'); });
            item.addEventListener('dragend', async () => {
                item.classList.remove('opacity-50');
                refreshLabels();
                const ids = [...list.querySelectorAll('.element-item')].map((el) => Number(el.dataset.elementId));
                try {
                    const response = await fetch(list.dataset.reorderUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ ids }),
                    });
                    if (!response.ok) throw new Error('reorder failed');
                } catch (error) {
                    window.location.reload();
                }
            });
            item.addEventListener('dragover', (e) => {
                e.preventDefault();
                if (!dragged || dragged === item) return;
                const rect = item.getBoundingClientRect();
                const after = (e.clientY - rect.top) > rect.height / 2;
                list.insertBefore(dragged, after ? item.nextSibling : item);
            });
        });
    </script>
</x-app-layout>
