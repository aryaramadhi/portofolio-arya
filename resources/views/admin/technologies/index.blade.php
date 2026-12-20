@extends('admin.layouts.app')

@section('title', 'Kelola Technologies')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Technologies</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola daftar teknologi/tools yang digunakan pada proyek.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Form Tambah --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
        <form action="{{ route('admin.technologies.store') }}" method="POST" class="flex flex-col gap-3 sm:flex-row">
            @csrf
            <input type="text" name="name" placeholder="Nama teknologi baru (mis. Laravel, Kotlin, Tailwind CSS)"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                required>
            <button type="submit"
                class="shrink-0 rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                + Tambah
            </button>
        </form>
    </div>

    {{-- Tabel Daftar --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Nama Teknologi</th>
                    <th class="px-5 py-3">Dipakai di Proyek</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($technologies as $technology)
                    <tr>
                        <td class="px-5 py-3">
                            <form action="{{ route('admin.technologies.update', $technology) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $technology->name }}"
                                    class="rounded-md border border-slate-300 px-2.5 py-1 text-sm focus:border-indigo-500 focus:outline-none">
                                <button type="submit" class="rounded-md bg-slate-800 px-3 py-1 text-xs font-medium text-white hover:bg-slate-700">
                                    Simpan
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $technology->projects_count }}</td>
                        <td class="px-5 py-3 text-right">
                            <form action="{{ route('admin.technologies.destroy', $technology) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus teknologi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-slate-500">Belum ada teknologi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection