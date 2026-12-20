@extends('layouts.app')

@section('title', 'Skills — Arya Ramadhi')

@section('content')
    @php
        $categoryLabels = [
            'language' => 'Programming Languages',
            'framework' => 'Frameworks & Libraries',
            'database' => 'Databases',
            'tool' => 'Development Tools',
        ];
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-10">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Skills &amp; Technologies</h1>
            <p class="mt-2 text-base text-slate-600">Teknologi, bahasa pemrograman, dan tools yang saya gunakan dalam pengembangan aplikasi.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            @forelse($categoryLabels as $key => $label)
                @if(isset($skills[$key]) && $skills[$key]->isNotEmpty())
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="mb-5 text-lg font-semibold text-slate-900">{{ $label }}</h2>
                        <div class="space-y-4">
                            @foreach($skills[$key] as $skill)
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between text-sm">
                                        <span class="font-medium text-slate-700">{{ $skill->name }}</span>
                                        <span class="text-xs font-medium text-slate-500">{{ $skill->level }}%</span>
                                    </div>
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-indigo-600" style="width: {{ $skill->level }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @empty
                <p class="text-sm text-slate-500">Belum ada data skill.</p>
            @endforelse
        </div>
    </div>
@endsection