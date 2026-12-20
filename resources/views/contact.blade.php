@extends('layouts.app')

@section('title', 'Contact — Arya Ramadhi')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-10">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Hubungi Saya</h1>
            <p class="mt-2 text-base text-slate-600">Punya pertanyaan, ide kolaborasi, atau proyek menarik? Kirim pesan melalui form di bawah ini.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-8 md:grid-cols-3">
            {{-- Form Kontak --}}
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm md:col-span-2">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
                    >
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
                    >
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="subject" class="mb-1.5 block text-sm font-medium text-slate-700">Subjek</label>
                    <input
                        id="subject"
                        type="text"
                        name="subject"
                        value="{{ old('subject') }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
                    >
                    @error('subject') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="message" class="mb-1.5 block text-sm font-medium text-slate-700">Pesan</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none"
                    >{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">
                    Kirim Pesan
                </button>
            </form>

            {{-- Informasi Kontak --}}
            <aside class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Informasi Kontak</h2>
                <div class="space-y-3 text-sm text-slate-600">
                    <div>
                        <p class="font-medium text-slate-900">Lokasi</p>
                        <p>Yogyakarta, Indonesia</p>
                    </div>
                    <div>
                        <p class="font-medium text-slate-900">GitHub</p>
                        <a href="https://github.com/aryaramadhi" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">
                            github.com/aryaramadhi
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection