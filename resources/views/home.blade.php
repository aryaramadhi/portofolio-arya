@extends('layouts.app')

@section('title', 'Home — Arya Ramadhi')

@section('content')
    {{-- Hero Section --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col-reverse items-center gap-12 px-4 py-20 sm:px-6 md:flex-row md:justify-between lg:px-8 lg:py-24">
            <div class="max-w-2xl text-center md:text-left">
                <p class="mb-3 text-sm font-semibold tracking-wide text-indigo-600 uppercase">
                    Full-Stack Web &amp; Mobile Developer
                </p>
                <h1 class="mb-5 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                    Halo, saya Arya Ramadhi.
                </h1>
                <p class="mb-8 text-lg leading-relaxed text-slate-600">
                    Mahasiswa Teknologi Rekayasa Perangkat Lunak yang berfokus membangun aplikasi web dan mobile modern yang bersih, cepat, dan mudah digunakan.
                </p>
                <div class="flex flex-wrap justify-center gap-4 md:justify-start">
                    <a href="{{ route('projects.index') }}" class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        Lihat Proyek
                    </a>
                    <a href="{{ route('contact') }}" class="rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Hubungi Saya
                    </a>
                </div>
            </div>

            {{-- Profile Avatar Placeholder (bisa diganti foto nanti) --}}
            <div class="flex h-48 w-48 shrink-0 items-center justify-center rounded-full border-4 border-indigo-100 bg-indigo-50 text-5xl font-bold text-indigo-600 shadow-sm sm:h-56 sm:w-56">
                AR
            </div>
        </div>
    </section>

    {{-- Featured Projects Section --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-10 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Featured Projects</h2>
                <p class="mt-2 text-sm text-slate-600">Beberapa proyek pilihan yang pernah saya kerjakan.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="shrink-0 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($featuredProjects as $project)
                <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    @if($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="h-44 w-full object-cover">
                    @else
                        <div class="flex h-44 w-full items-center justify-center bg-slate-100 text-sm font-medium text-slate-400">
                            {{ $project->category->name ?? 'Project' }}
                        </div>
                    @endif

                    <div class="flex flex-1 flex-col p-5">
                        @if($project->category)
                            <span class="mb-2 inline-block w-fit rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                                {{ $project->category->name }}
                            </span>
                        @endif

                        <h3 class="mb-2 text-lg font-semibold text-slate-900">
                            <a href="{{ route('projects.show', $project) }}" class="hover:text-indigo-600">
                                {{ $project->title }}
                            </a>
                        </h3>

                        <p class="mb-4 line-clamp-2 flex-1 text-sm text-slate-600">
                            {{ $project->summary ?? $project->description }}
                        </p>

                        <div class="flex flex-wrap gap-1.5">
                            @foreach($project->technologies->take(3) as $tech)
                                <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">
                                    {{ $tech->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-sm text-slate-500">Belum ada proyek unggulan.</p>
            @endforelse
        </div>
    </section>
@endsection