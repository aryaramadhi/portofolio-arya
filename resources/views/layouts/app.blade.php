<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Arya Ramadhi — Software Developer')</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Asset Bundling via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">

    {{-- Navbar Responsif (Alpine.js untuk menu mobile) --}}
    <header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            {{-- Logo / Brand --}}
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-slate-900">
                Arya<span class="text-indigo-600">.</span>
            </a>

            {{-- Navigasi Desktop --}}
            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ url('/') }}" class="transition hover:text-indigo-600">Home</a>
                <a href="{{ url('/about') }}" class="transition hover:text-indigo-600">About</a>
                <a href="{{ url('/skills') }}" class="transition hover:text-indigo-600">Skills</a>
                <a href="{{ url('/projects') }}" class="transition hover:text-indigo-600">Projects</a>
                <a href="{{ url('/contact') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-white transition hover:bg-indigo-700">
                    Contact
                </a>
            </nav>

            {{-- Tombol Hamburger Mobile --}}
            <button @click="open = !open" type="button" class="inline-flex items-center justify-center rounded-md p-2 text-slate-600 hover:bg-slate-100 md:hidden" aria-label="Toggle Menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Menu Dropdown Mobile --}}
        <div x-show="open" x-transition class="border-t border-slate-200 bg-white md:hidden">
            <nav class="flex flex-col space-y-1 px-4 py-3 text-sm font-medium text-slate-700">
                <a href="{{ url('/') }}" class="rounded-md px-3 py-2 hover:bg-slate-50">Home</a>
                <a href="{{ url('/about') }}" class="rounded-md px-3 py-2 hover:bg-slate-50">About</a>
                <a href="{{ url('/skills') }}" class="rounded-md px-3 py-2 hover:bg-slate-50">Skills</a>
                <a href="{{ url('/projects') }}" class="rounded-md px-3 py-2 hover:bg-slate-50">Projects</a>
                <a href="{{ url('/contact') }}" class="rounded-md px-3 py-2 font-semibold text-indigo-600 hover:bg-indigo-50">Contact</a>
            </nav>
        </div>
    </header>

    {{-- Konten Utama Halaman --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} Arya Ramadhi. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="https://github.com/aryaramadhi" target="_blank" rel="noopener" class="transition hover:text-slate-900">GitHub</a>
                <a href="{{ url('/contact') }}" class="transition hover:text-slate-900">Contact</a>
            </div>
        </div>
    </footer>

</body>
</html>