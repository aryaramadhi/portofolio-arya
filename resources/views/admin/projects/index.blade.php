@extends('admin.layouts.app')

@section('title', 'Kelola Projects')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Projects</h1>
            <p class="mt-1 text-sm text-slate-600">Kelola daftar proyek portofolio kamu.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}"
           class="w-fit rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
            + Tambah Proyek
        </a>
    </div>

    {{-- Tabel Projects --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                    <tr>
                        <th class="px-6 py-3.5">Proyek</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Featured</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($projects as $project)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if(!empty($project->thumbnail))
                                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                             alt="{{ $project->title }}"
                                             class="h-10 w-14 shrink-0 rounded-md object-cover border border-slate-200">
                                    @else
                                        <div class="flex h-10 w-14 shrink-0 items-center justify-center rounded-md border border-slate-200 bg-slate-100 text-[10px] font-medium text-slate-400">
                                            No Img
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $project->title }}</div>
                                        <div class="text-xs text-slate-500">{{ $project->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $project->category->name ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if($project->status === 'published')
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Published</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $project->is_featured ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.projects.edit', $project) }}"
                                       class="font-medium text-indigo-600 hover:text-indigo-700">Edit</a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                          onsubmit="return confirm('Hapus proyek ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada proyek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $projects->withQueryString()->links() }}
    </div>
@endsection