<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — Arya Ramadhi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold tracking-tight text-slate-900">
                    Admin<span class="text-indigo-600">.</span>
                </a>
                <nav class="hidden items-center gap-5 text-sm font-medium text-slate-600 sm:flex">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                <a href="{{ route('admin.projects.index') }}" class="hover:text-indigo-600">Projects</a>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-indigo-600">Categories</a>
                <a href="{{ route('admin.technologies.index') }}" class="hover:text-indigo-600">Technologies</a>
                <a href="{{ route('admin.skills.index') }}" class="hover:text-indigo-600">Skills</a>
                <a href="{{ route('admin.messages.index') }}" class="hover:text-indigo-600">Messages</a>
                <a href="{{ route('home') }}" target="_blank" class="hover:text-indigo-600">Lihat Website &rarr;</a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-500 sm:inline">{{ auth()->user()?->name }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3.5 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>