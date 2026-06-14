@extends('studio.layout')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 border border-slate-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center"><i class="fas fa-music"></i></div>
            <div>
                <p class="text-2xl font-bold">{{ $totalTracks }}</p>
                <p class="text-xs text-slate-500">Bank Lagu</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-5 border border-slate-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center"><i class="fas fa-list"></i></div>
            <div>
                <p class="text-2xl font-bold">{{ $totalPlaylists }}</p>
                <p class="text-xs text-slate-500">Playlist</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-5 border border-slate-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center"><i class="fas fa-calendar-day"></i></div>
            <div>
                <p class="text-2xl font-bold">{{ $todaySchedules->count() }}</p>
                <p class="text-xs text-slate-500">Acara Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-5 border border-slate-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg {{ $activeLive ? 'bg-red-100 text-red-600' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center"><i class="fas fa-tower-broadcast"></i></div>
            <div>
                <p class="text-2xl font-bold {{ $activeLive ? 'text-red-500' : '' }}">{{ $nowPlaying['listeners'] ?? 0 }}</p>
                <p class="text-xs text-slate-500">Pendengar</p>
            </div>
        </div>
    </div>
</div>

{{-- Now Playing --}}
<div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
    <div class="flex items-start justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Now Playing</span>
            <h2 class="text-lg font-bold mt-1">{{ $nowPlaying['title'] ?? 'Offline' }}</h2>
            <p class="text-sm text-slate-500">{{ $nowPlaying['artist'] ?? '' }}</p>
            <div class="flex items-center gap-4 mt-2 text-xs text-slate-400">
                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full {{ $nowPlaying['online'] ? 'bg-emerald-500' : 'bg-red-500' }}"></span> {{ $nowPlaying['online'] ? 'Online' : 'Offline' }}</span>
                @if($nowPlaying['listeners'])
                <span><i class="fas fa-headphones mr-1"></i> {{ $nowPlaying['listeners'] }} pendengar</span>
                @endif
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('studio.tracks') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition"><i class="fas fa-upload mr-1.5"></i>Upload Lagu</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Today's Schedule --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2"><i class="fas fa-calendar-day text-blue-500"></i> Jadwal Hari Ini</h3>
        @if ($todaySchedules->isEmpty())
        <div class="text-center py-8 text-slate-400 text-sm">
            <i class="fas fa-calendar-xmark text-3xl mb-2 block text-slate-300"></i>
            Tidak ada acara hari ini
        </div>
        @else
        <div class="space-y-2">
            @foreach ($todaySchedules as $s)
            <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition">
                <div class="w-1 h-10 rounded-full" style="background: {{ $s->color }}"></div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-sm text-slate-900">{{ $s->name }}</p>
                    <p class="text-xs text-slate-500">{{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }}</p>
                </div>
                <span class="text-xs px-2 py-1 rounded-full font-medium
                    @if($s->show_type === 'live_dj') bg-red-100 text-red-600
                    @elseif($s->show_type === 'relay') bg-purple-100 text-purple-600
                    @else bg-blue-100 text-blue-600
                    @endif">
                    {{ str_replace('_', ' ', $s->show_type) }}
                </span>
            </div>
            @endforeach
        </div>
        @endif
        <a href="{{ route('studio.schedules') }}" class="mt-3 inline-block text-xs text-blue-600 hover:text-blue-800 font-semibold">Atur Jadwal <i class="fas fa-arrow-right ml-1"></i></a>
    </div>

    {{-- Recent Activity --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2"><i class="fas fa-clock-rotate-left text-slate-400"></i> Riwayat Putar</h3>
        @if ($recentLogs->isEmpty())
        <div class="text-center py-8 text-slate-400 text-sm">
            <i class="fas fa-music text-3xl mb-2 block text-slate-300"></i>
            Belum ada riwayat
        </div>
        @else
        <div class="space-y-2">
            @foreach ($recentLogs as $log)
            <div class="flex items-center gap-3 p-2 rounded-lg text-sm">
                <i class="fas fa-circle text-[6px] {{ $log->source === 'autodj' ? 'text-blue-400' : ($log->source === 'live' ? 'text-red-400' : 'text-purple-400') }}"></i>
                <div class="flex-1 min-w-0">
                    <p class="truncate text-slate-700">{{ $log->audioTrack?->title ?? 'Unknown' }}</p>
                </div>
                <span class="text-xs text-slate-400">{{ $log->played_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

{{-- Station Selector (for multi-station) --}}
@if ($allStations->count() > 1)
<div class="mt-6 bg-white rounded-xl border border-slate-200 p-5">
    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2"><i class="fas fa-tower-cell text-slate-400"></i> Semua Stasiun</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach ($allStations as $s)
        <a href="?station_id={{ $s->id }}" class="block p-3 rounded-lg border border-slate-200 hover:border-blue-300 hover:bg-blue-50 transition text-center {{ $s->id === $station->id ? 'border-blue-500 bg-blue-50' : '' }}">
            <p class="font-medium text-sm text-slate-900">{{ $s->name }}</p>
            <p class="text-xs text-slate-400">{{ $s->slug }}</p>
        </a>
        @endforeach
    </div>
</div>
@endif
@endsection
