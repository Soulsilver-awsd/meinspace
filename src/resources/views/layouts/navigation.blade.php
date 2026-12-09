<nav x-data="{ open: false }" class="border-b border-neutral-200 bg-white dark:border-neutral-800 dark:bg-neutral-900">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('elements.index') }}" class="flex shrink-0 items-center gap-2.5">
                    <x-application-logo class="h-9 w-9" />
                    <span class="text-lg font-bold tracking-tight">MeInSpace</span>
                </a>

                <div class="hidden space-x-6 sm:ms-8 sm:flex">
                    <x-nav-link :href="route('elements.index')" :active="request()->routeIs('elements.*')">
                        Editor
                    </x-nav-link>
                    <x-nav-link :href="route('stats')" :active="request()->routeIs('stats')">
                        Estadísticas
                    </x-nav-link>
                    <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                        Perfil
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden items-center gap-4 sm:flex">
                @if(Auth::user()->slug)
                    <a href="{{ url('/'.Auth::user()->slug) }}" target="_blank" class="text-sm text-neutral-500 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">
                        Ver mi página ↗
                    </a>
                @endif
                <span class="text-sm text-neutral-500 dark:text-neutral-400">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
                        Cerrar sesión
                    </button>
                </form>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-neutral-500 hover:bg-neutral-100 hover:text-neutral-700 focus:outline-none dark:hover:bg-neutral-800 dark:hover:text-neutral-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-neutral-200 dark:border-neutral-800 sm:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-responsive-nav-link :href="route('elements.index')" :active="request()->routeIs('elements.*')">Editor</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('stats')" :active="request()->routeIs('stats')">Estadísticas</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">Perfil</x-responsive-nav-link>
            @if(Auth::user()->slug)
                <x-responsive-nav-link :href="url('/'.Auth::user()->slug)">Ver mi página</x-responsive-nav-link>
            @endif
        </div>
        <div class="border-t border-neutral-200 px-4 py-3 dark:border-neutral-800">
            <div class="font-medium">{{ Auth::user()->name }}</div>
            <div class="text-sm text-neutral-500 dark:text-neutral-400">{{ Auth::user()->email }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full rounded-full bg-neutral-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-neutral-900">Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>
