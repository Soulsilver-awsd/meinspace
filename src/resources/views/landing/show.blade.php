<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <title>{{ $user->name }} · MeInSpace</title>
    @vite(['resources/css/app.css'])
    <style>
        body { background-image: url('{{ $backgroundUrl }}'); background-size: cover; background-position: center; background-attachment: fixed; }
    </style>
</head>
<body class="min-h-screen bg-neutral-900/70 font-sans text-neutral-900 antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-md flex-col items-center px-5 py-12">
        <div class="w-full rounded-3xl bg-white/90 p-6 shadow-2xl backdrop-blur sm:p-8" style="{{ $backgroundUrl ? '' : 'background-image: linear-gradient(160deg,#312e81,#701a75); color:#fff;' }}">
            <div class="flex flex-col items-center text-center">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Photo of {{ $user->name }}" class="h-24 w-24 rounded-full object-cover ring-4 ring-white/70">
                @endif
                <h1 class="mt-4 text-2xl font-bold">{{ $user->name }}</h1>
                @if($user->bio)
                    <p class="mt-2 text-sm opacity-80">{{ $user->bio }}</p>
                @endif
            </div>

            <div class="mt-8 flex flex-col gap-3">
                @forelse($elements as $element)
                    <a href="{{ route('element.click', $element) }}" target="_blank" rel="noopener"
                       class="flex items-center gap-3 rounded-2xl bg-neutral-900/90 px-4 py-3 font-medium text-white shadow transition hover:scale-[1.01] hover:bg-neutral-800">
                        <img src="{{ asset($element->type->icon()) }}" alt="" class="h-6 w-6 shrink-0">
                        <span class="truncate">{{ $element->displayTitle() }}</span>
                    </a>
                @empty
                    <p class="text-center text-sm opacity-70">No elements to show yet.</p>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>
