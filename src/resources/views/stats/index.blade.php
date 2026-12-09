<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">Estadísticas</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow dark:bg-neutral-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">Clics totales</p>
                <p class="mt-1 text-3xl font-bold">{{ $totalClicks }}</p>

                <table class="mt-6 w-full text-left text-sm">
                    <thead>
                        <tr class="border-b text-gray-500 dark:text-gray-400">
                            <th class="py-2 pr-4 font-medium">Elemento</th>
                            <th class="py-2 font-medium">Clics</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($elements as $element)
                            <tr class="border-b last:border-0">
                                <td class="py-2 pr-4">{{ $element->displayTitle() }}</td>
                                <td class="py-2">{{ $element->clicks }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-gray-500 dark:text-gray-400">Todavía no hay elementos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
