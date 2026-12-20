@extends('layouts.app')

@section('title', 'About — Arya Ramadhi')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        {{-- Profil Pribadi --}}
        <section class="mb-14">
            <h1 class="mb-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Tentang Saya</h1>
            <div class="space-y-4 text-base leading-relaxed text-slate-600">
                <p>
                    Saya <strong class="font-semibold text-slate-900">Arya Ramadhi</strong>, mahasiswa program D-IV Teknologi Rekayasa Perangkat Lunak di Sekolah Vokasi, Universitas Gadjah Mada.
                </p>
                <p>
                    Saya memiliki minat besar dalam pengembangan perangkat lunak full-stack (Laravel, Tailwind CSS, MySQL) dan aplikasi mobile Android (Kotlin, Jetpack Compose), serta tertarik menggabungkan teknologi dengan solusi bisnis yang berdampak.
                </p>
            </div>
        </section>

        {{-- Pengalaman --}}
        <section class="mb-14">
            <h2 class="mb-6 text-2xl font-bold tracking-tight text-slate-900">Pengalaman</h2>
            <div class="space-y-6 border-l-2 border-indigo-100 pl-6">
                @forelse($experiences as $exp)
                    <div class="relative">
                        <span class="absolute -left-[31px] top-1.5 h-3 w-3 rounded-full bg-indigo-600"></span>
                        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <h3 class="text-lg font-semibold text-slate-900">{{ $exp->role }}</h3>
                                <span class="text-xs font-medium text-indigo-600">
                                    {{ $exp->start_date->format('M Y') }} — {{ $exp->end_date ? $exp->end_date->format('M Y') : 'Sekarang' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm font-medium text-slate-700">
                                {{ $exp->company }}@if($exp->location) &middot; {{ $exp->location }}@endif
                            </p>
                            @if($exp->description)
                                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $exp->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data pengalaman.</p>
                @endforelse
            </div>
        </section>

        {{-- Pendidikan --}}
        <section>
            <h2 class="mb-6 text-2xl font-bold tracking-tight text-slate-900">Pendidikan</h2>
            <div class="space-y-4">
                @forelse($educations as $edu)
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="text-lg font-semibold text-slate-900">{{ $edu->institution }}</h3>
                            <span class="text-xs font-medium text-indigo-600">
                                {{ $edu->start_year }} — {{ $edu->end_year ?? 'Sekarang' }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm font-medium text-slate-700">
                            {{ $edu->degree }}@if($edu->field_of_study) — {{ $edu->field_of_study }}@endif
                        </p>
                        @if($edu->description)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $edu->description }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data pendidikan.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection