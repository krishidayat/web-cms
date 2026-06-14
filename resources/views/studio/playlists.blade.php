@extends('studio.layout')
@section('title', 'Playlist')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @php $icons = \App\Models\Playlist::getPeriodIcons(); @endphp
    @forelse ($playlists as $p)
    <a href="{{ route('studio.playlist.show', $p) }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-blue-300 hover:shadow-md transition group">
        <div class="flex items-start justify-between">
            <div>
                <span class="text-2xl">{{ $icons[$p->period] ?? '📋' }}</span>
                <h3 class="font-bold text-slate-900 mt-2">{{ $p->name }}</h3>
                <p class="text-xs text-slate-400">{{ $p->period }}</p>
            </div>
            <span class="text-2xl font-bold text-slate-300 group-hover:text-blue-500 transition">{{ $p->active_items_count }}</span>
        </div>
        <div class="mt-3 flex items-center gap-2 text-xs text-slate-400">
            <i class="fas fa-music"></i>
            <span>{{ $p->active_items_count }} lagu</span>
        </div>
    </a>
    @empty
    <div class="col-span-full text-center py-12 text-slate-400">
        <i class="fas fa-list text-3xl mb-2 block text-slate-300"></i>
        Belum ada playlist
    </div>
    @endforelse
</div>
@endsection
