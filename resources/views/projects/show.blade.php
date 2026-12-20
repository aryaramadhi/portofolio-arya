@extends('layouts.app')

@section('title', $project->title . ' — Arya Ramadhi')

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <a href="{{ route('projects.index') }}" class="mb-6 inline-flex items-center text-sm font-medium text-slate-600 transition hover:text-indigo-600">
            &larr; Kembali ke Projects
        </a>

        <div class="mb-6">
            @if($project->category)
                <span class="mb-3 inline-block rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                    {{ $project->category->name }}
                </span>
            @endif
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                {{ $project->title }}
            </h1>
            @if($project->summary)
                <p class="mt-3 text-lg text-slate-600">{{ $project->summary }}</p>
            @endif
        </div>

        @if($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="mb-8 w-full rounded-xl border border-slate-200 object-cover shadow-sm">
        @endif

        <div class="mb-8 flex flex-wrap gap-3">
            @if($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Lihat Kode (GitHub)
                </a>
            @endif
            @if($project->demo_url)
                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Live Demo
                </a>
            @endif
        </div>

        <div class="mb-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-3 text-lg font-semibold text-slate-900">Deskripsi Proyek</h2>
            <div class="space-y-4 text-base leading-relaxed whitespace-pre-line text-slate-600">{{ $project->description }}</div>
        </div>

        @if($project->technologies->isNotEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-3 text-lg font-semibold text-slate-900">Teknologi yang Digunakan</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($project->technologies as $tech)
                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700">
                            {{ $tech->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection