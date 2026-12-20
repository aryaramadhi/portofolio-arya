@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-600">Ringkasan data website portofolio kamu.</p>
    </div>

    {{-- Kartu Statistik --}}
    <div class="mb-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Projects</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['projects'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Categories</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['categories'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Skills</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['skills'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Pesan Belum Dibaca</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['unread_messages'] }}</p>
        </div>
    </div>

    {{-- Pesan Terbaru --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Pesan Masuk Terbaru</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentMessages as $msg)
                <div class="flex flex-col gap-1 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">{{ $msg->subject }}</p>
                        <p class="text-xs text-slate-500">{{ $msg->name }} ({{ $msg->email }})</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $msg->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="px-6 py-8 text-center text-sm text-slate-500">Belum ada pesan masuk.</p>
            @endforelse
        </div>
    </div>
@endsection