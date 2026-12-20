@extends('admin.layouts.app')

@section('title', 'Edit Proyek')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">&larr; Kembali ke Projects</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Edit Proyek: {{ $project->title }}</h1>
    </div>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="title" class="mb-1.5 block text-sm font-medium text-slate-700">Judul Proyek *</label>
                <input id="title" type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none">
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
                <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="summary" class="mb-1.5 block text-sm font-medium text-slate-700">Ringkasan Singkat</label>
            <input id="summary" type="text" name="summary" value="{{ old('summary', $project->summary) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none">
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi Lengkap *</label>
            <textarea id="description" name="description" rows="5" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none">{{ old('description', $project->description) }}</textarea>
            @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="github_url" class="mb-1.5 block text-sm font-medium text-slate-700">URL GitHub</label>
                <input id="github_url" type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none">
            </div>

            <div>
                <label for="demo_url" class="mb-1.5 block text-sm font-medium text-slate-700">URL Live Demo</label>
                <input id="demo_url" type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="thumbnail" class="mb-1.5 block text-sm font-medium text-slate-700">Ganti Thumbnail (opsional)</label>
                <input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                @if($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="mt-2 h-20 rounded border border-slate-200 object-cover">
                @endif
            </div>

            <div>
                <label for="status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 focus:outline-none">
                    <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
        </div>

        <div>
            <span class="mb-2 block text-sm font-medium text-slate-700">Teknologi yang Digunakan</span>
            <div class="flex flex-wrap gap-3">
                @foreach($technologies as $tech)
                    <label class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-slate-700 hover:bg-slate-50">
                        <input type="checkbox" name="technologies[]" value="{{ $tech->id }}" {{ in_array($tech->id, old('technologies', $selectedTechIds)) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>{{ $tech->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span>Tampilkan sebagai Featured Project di halaman Home</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Update Proyek
            </button>
            <a href="{{ route('admin.projects.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection