@extends('admin.layouts.app')

@section('title', 'Kelola Messages')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Messages</h1>
        <p class="mt-1 text-sm text-slate-500">Pesan yang masuk dari halaman Contact.</p>
    </div>

    <div class="space-y-4">
        @forelse($messages as $message)
            <div class="rounded-xl border {{ $message->is_read ? 'border-slate-200 bg-white' : 'border-indigo-200 bg-indigo-50/40' }} p-5">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-slate-900">{{ $message->name }}</h3>
                            @unless($message->is_read)
                                <span class="rounded-full bg-indigo-600 px-2 py-0.5 text-[10px] font-medium text-white">Baru</span>
                            @endunless
                        </div>
                        <p class="text-xs text-slate-500">{{ $message->email }} &middot; {{ $message->created_at->diffForHumans() }}</p>
                        @if(!empty($message->subject))
                            <p class="mt-2 text-sm font-medium text-slate-800">{{ $message->subject }}</p>
                        @endif
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-600">{{ $message->message }}</p>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        @unless($message->is_read)
                            <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg border border-indigo-200 bg-white px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endunless

                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white px-5 py-10 text-center text-sm text-slate-500">
                Belum ada pesan masuk.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $messages->links() }}
    </div>
@endsection