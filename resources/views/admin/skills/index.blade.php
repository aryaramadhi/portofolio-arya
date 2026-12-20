@extends('admin.layouts.app')

@section('title', 'Kelola Skills')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Skills</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola keahlian yang ditampilkan di halaman Skills.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Form Tambah --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
        <form action="{{ route('admin.skills.store') }}" method="POST" class="grid grid-cols-1 gap-3 sm:grid-cols-4">
            @csrf
            <input type="text" name="name" placeholder="Nama Skill (mis. Laravel)"
                class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                required>
            <input type="text" name="category" placeholder="Kategori (mis. Backend)"
                class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                required>
            <input type="number" name="level" min="1" max="100" placeholder="Level 1-100 (opsional)"
                class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            <button type="submit"
                class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                + Tambah Skill
            </button>
        </form>
    </div>

    {{-- Tabel Daftar --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Edit Skill (Nama / Kategori / Level)</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($skills as $skill)
                    <tr>
                        <td class="px-5 py-3">
                            <form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $skill->name }}"
                                    class="rounded-md border border-slate-300 px-2.5 py-1 text-sm focus:border-indigo-500 focus:outline-none" required>
                                <input type="text" name="category" value="{{ $skill->category }}"
                                    class="rounded-md border border-slate-300 px-2.5 py-1 text-sm focus:border-indigo-500 focus:outline-none" required>
                                <input type="number" name="level" value="{{ $skill->level }}" min="1" max="100"
                                    class="w-20 rounded-md border border-slate-300 px-2.5 py-1 text-sm focus:border-indigo-500 focus:outline-none" placeholder="%">
                                <button type="submit" class="rounded-md bg-slate-800 px-3 py-1 text-xs font-medium text-white hover:bg-slate-700">
                                    Simpan
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus skill ini?');">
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
                        <td colspan="2" class="px-5 py-8 text-center text-slate-500">Belum ada skill.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection