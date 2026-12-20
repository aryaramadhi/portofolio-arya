@extends('layouts.app')

@section('title', 'Projects — Arya Ramadhi')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Projects</h1>
            <p class="mt-2 text-base text-slate-600">Kumpulan proyek web, mobile, dan desktop yang pernah saya kerjakan.</p>
        </div>

        {{-- Search & Filter Kategori --}}
        <form action="{{ route('projects.index') }}" method="GET" class="mb-10 flex flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau deskripsi proyek..."
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none sm:max-w-xs"
            >

            <select
                name="category"
                class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
            >
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" {{ $categorySlug === $category->slug ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Filter
                </button>
                @if($search || $categorySlug)
                    <a href="{{ route('projects.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Grid Daftar Proyek --}}
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($projects as $project)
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

                        <h2 class="mb-2 text-lg font-semibold text-slate-900">
                            <a href="{{ route('projects.show', $project) }}" class="hover:text-indigo-600">
                                {{ $project->title }}
                            </a>
                        </h2>

                        <p class="mb-4 line-clamp-2 flex-1 text-sm text-slate-600">
                            {{ $project->summary ?? $project->description }}
                        </p>

                        <div class="mb-4 flex flex-wrap gap-1.5">
                            @foreach($project->technologies as $tech)
                                <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">
                                    {{ $tech->name }}
                                </span>
                            @endforeach
                        </div>

                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3 text-sm">
                            <a href="{{ route('projects.show', $project) }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                                View Details &rarr;
                            </a>
                            <div class="flex items-center gap-3">
                                @if(!empty($project->github_url))
                                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="text-slate-500 hover:text-slate-900">
                                        GitHub
                                    </a>
                                @endif
                                @if(!empty($project->demo_url))
                                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-700">
                                        Live Demo
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <p class="text-sm text-slate-500">Tidak ada proyek yang sesuai dengan pencarian atau filter.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $projects->withQueryString()->links() }}
        </div>
    </div>
@endsection