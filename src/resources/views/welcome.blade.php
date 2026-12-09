<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <title>MeInSpace — All your links in one page</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-neutral-900 antialiased dark:bg-neutral-950 dark:text-neutral-100">
    <header class="mx-auto flex w-full max-w-6xl items-center justify-between px-5 py-5">
        <a href="/" class="flex items-center gap-2.5">
            <x-application-logo class="h-10 w-10" />
            <span class="text-xl font-bold tracking-tight">MeInSpace</span>
        </a>
        <nav class="flex items-center gap-3 text-sm font-medium">
            @auth
                <a href="{{ route('elements.index') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Go to my editor</a>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 text-neutral-500 hover:text-neutral-900 dark:text-neutral-300 dark:hover:text-white">Log in</a>
                <a href="{{ route('register') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Create my page</a>
            @endauth
        </nav>
    </header>

    <main class="mx-auto grid w-full max-w-6xl gap-12 px-5 pb-24 pt-8 lg:grid-cols-2 lg:items-center lg:pt-16">
        <section>
            <p class="inline-flex rounded-full border border-neutral-200 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:border-neutral-800 dark:text-neutral-400">Your personal page</p>
            <h1 class="mt-5 text-5xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl">All your links,<br>one single page.</h1>
            <p class="mt-5 max-w-lg text-lg text-neutral-500 dark:text-neutral-400">
                Create your MeInSpace in minutes: pick a background, upload your photo, tell the world who you are, and add your networks. Share one link in your bio.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('elements.index') }}" class="rounded-full bg-neutral-900 px-7 py-3.5 font-semibold text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Open my editor</a>
                @else
                    <a href="{{ route('register') }}" class="rounded-full bg-neutral-900 px-7 py-3.5 font-semibold text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Create my page for free</a>
                    <a href="{{ route('login') }}" class="rounded-full border border-neutral-300 px-7 py-3.5 font-semibold hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-900">I already have an account</a>
                @endauth
            </div>
            <ul class="mt-10 grid max-w-lg grid-cols-3 gap-4 text-center text-sm">
                <li class="rounded-2xl border border-neutral-200 p-3 dark:border-neutral-800"><span class="block text-xl font-bold">7</span>links per page</li>
                <li class="rounded-2xl border border-neutral-200 p-3 dark:border-neutral-800"><span class="block text-xl font-bold">6</span>backgrounds included</li>
                <li class="rounded-2xl border border-neutral-200 p-3 dark:border-neutral-800"><span class="block text-xl font-bold">1 click</span>counter per link</li>
            </ul>
        </section>

        <section aria-label="Example MeInSpace page" class="mx-auto w-full max-w-sm">
            <div class="rounded-[2rem] p-6 shadow-2xl ring-1 ring-black/5" style="background-image: linear-gradient(160deg,#7c3aed,#db2777 70%,#f59e0b);">
                <div class="flex flex-col items-center rounded-3xl bg-white/90 p-6 text-neutral-900 backdrop-blur">
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-violet-600 to-pink-600 text-3xl font-bold text-white ring-4 ring-white/70">You</div>
                    <p class="mt-4 text-xl font-bold">Your name</p>
                    <p class="mt-1 text-center text-sm text-neutral-500">Your short bio, here.</p>
                    <div class="mt-6 flex w-full flex-col gap-3">
                        @foreach(['instagram' => 'Instagram', 'youtube' => 'YouTube', 'github' => 'GitHub', 'linkedin' => 'LinkedIn'] as $network => $label)
                            <span class="flex items-center gap-3 rounded-2xl bg-neutral-900/90 px-4 py-3 font-medium text-white">
                                <img src="{{ asset('images/icons/'.$network.'.svg') }}" alt="" class="h-6 w-6">
                                {{ $label }}
                            </span>
                        @endforeach
                    </div>
                    <p class="mt-5 text-xs text-neutral-400">meinspace.com/tu-slug</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-neutral-200 py-8 dark:border-neutral-800">
        <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-3 px-5 text-sm text-neutral-500 dark:text-neutral-400">
            <span>© {{ date('Y') }} MeInSpace</span>
            <span>Facebook · YouTube · TikTok · Instagram · GitHub · LinkedIn · Email</span>
        </div>
    </footer>
</body>
</html>
