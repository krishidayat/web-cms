@extends('studio.layout')
@section('title', 'Rundown')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left: Clock + Now Playing + Queue --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Big Clock --}}
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-xl p-6 text-white">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-6xl font-bold tabular-nums tracking-widest" id="big-clock">00:00:00</div>
                    <div class="text-slate-400 text-sm mt-1" id="big-date">-</div>
                </div>
                <div class="text-right">
                    <div class="text-lg font-semibold text-emerald-400" id="active-show-name">{{ $activeSchedule?->name ?? 'AutoDJ' }}</div>
                    <div class="text-xs text-slate-400 mt-1">
                        @if ($activeSchedule)
                        {{ substr($activeSchedule->start_time, 0, 5) }} - {{ substr($activeSchedule->end_time, 0, 5) }}
                        @else
                        24 jam
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Now Playing --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 pulse-dot"></span> NOW PLAYING
                </h3>
                <span class="text-xs text-slate-400 flex items-center gap-3">
                    <span id="listener-count"><i class="fas fa-headphones mr-1"></i> {{ $nowPlaying['listeners'] ?? 0 }}</span>
                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $nowPlaying['online'] ? 'ON AIR' : 'OFFLINE' }}</span>
                </span>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-2xl shadow-lg shrink-0">
                    <i class="fas fa-tower-broadcast"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-xl font-bold text-slate-900 truncate" id="np-title">{{ $nowPlaying['title'] ?? 'Offline' }}</h2>
                    <p class="text-sm text-slate-500 truncate" id="np-artist">{{ $nowPlaying['artist'] ?? '' }}</p>
                    <div class="flex items-center gap-2 mt-2 text-xs">
                        <span id="np-source" class="px-2 py-0.5 rounded font-medium {{ $activeSchedule ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">{{ $activeSchedule?->name ?? 'AutoDJ' }}</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-slate-400" id="np-mount">{{ $station->stream_mount ?? '/stream' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Queue --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-list-ol text-slate-400"></i> ANTRIAN LAGU
                </h3>
                <span class="text-xs text-slate-400">{{ $queue->count() }} lagu</span>
            </div>
            @if ($queue->isEmpty())
            <div class="text-center py-8 text-slate-400 text-sm">
                <i class="fas fa-music text-3xl mb-2 block text-slate-300"></i>
                Tidak ada antrian
            </div>
            @else
            <div class="space-y-1">
                @foreach ($queue as $i => $item)
                <div class="flex items-center gap-3 p-3 rounded-lg transition text-sm {{ $i === 0 ? 'bg-emerald-50 border border-emerald-200' : 'hover:bg-slate-50' }}">
                    <span class="w-7 h-7 rounded-full {{ $i === 0 ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs font-bold shrink-0">{{ $i + 1 }}</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 shrink-0">
                        <i class="fas fa-music text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-slate-900 truncate">{{ $item->title }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $item->artist ?? '-' }}</p>
                    </div>
                    <span class="text-xs text-slate-400 shrink-0">{{ $item->duration ? gmdate('i:s', $item->duration) : '-' }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Right: Timeline + Next Shows --}}
    <div class="space-y-6">
        {{-- Timeline --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-clock text-slate-400"></i> TIMELINE
                </h3>
                <span class="text-xs text-slate-400">{{ now()->format('d M Y') }}</span>
            </div>
            <div class="space-y-0.5 max-h-[520px] overflow-y-auto scrollbar-thin pr-1">
                @php
                $nowTime = now()->format('H:i');
                $dayStart = now()->startOfDay();
                for ($h = 0; $h < 24; $h++):
                    $hour = $dayStart->copy()->addHours($h);
                    $hourStr = $hour->format('H:i');
                    $isPast = $hourStr < $nowTime;
                    $isCurrent = substr($hourStr, 0, 2) === substr($nowTime, 0, 2);
                    $matching = $todaySchedules->first(function ($s) use ($hourStr) {
                        return $hourStr >= substr($s->start_time, 0, 5) && $hourStr < substr($s->end_time, 0, 5);
                    });
                @endphp
                <div class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs transition
                    {{ $isCurrent ? 'bg-blue-100 ring-1 ring-blue-300 font-semibold' : ($isPast ? 'opacity-40' : 'hover:bg-slate-50') }}">
                    <span class="w-12 text-slate-500 {{ $isCurrent ? 'text-blue-700 text-sm' : '' }} font-mono">{{ $hourStr }}</span>
                    @if ($matching)
                    <span class="w-2 h-2 rounded-full shrink-0" style="background: {{ $matching->color ?? '#3B82F6' }}"></span>
                    <div class="flex-1 min-w-0">
                        <span class="text-slate-900 truncate block {{ $isCurrent ? 'text-blue-800' : '' }}">{{ $matching->name }}</span>
                        @if ($isCurrent)
                        <span class="text-[10px] text-blue-500">{{ substr($matching->start_time, 0, 5) }} - {{ substr($matching->end_time, 0, 5) }}</span>
                        @endif
                    </div>
                    @else
                    <span class="text-slate-300">-</span>
                    @endif
                    @if ($isCurrent && $matching)
                    <span class="w-2 h-2 rounded-full bg-emerald-500 pulse-dot shrink-0"></span>
                    @endif
                </div>
                @php endfor; @endphp
            </div>
        </div>

        {{-- Upcoming Shows --}}
        @if ($nextSchedules->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-calendar-plus text-slate-400"></i> ACARA BERIKUTNYA
                </h3>
                <span class="text-xs text-slate-400">{{ $nextSchedules->count() }}</span>
            </div>
            <div class="space-y-2">
                @foreach ($nextSchedules as $s)
                <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-xs shrink-0" style="background: {{ $s->color }}">
                        {{ substr($s->start_time, 0, 5) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-sm text-slate-900 truncate">{{ $s->name }}</p>
                        <p class="text-xs text-slate-400">{{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full font-medium shrink-0
                        @if($s->show_type === 'live_dj') bg-red-100 text-red-600
                        @elseif($s->show_type === 'relay') bg-purple-100 text-purple-600
                        @else bg-blue-100 text-blue-600
                        @endif">{{ str_replace('_', ' ', $s->show_type) }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateClock() {
    var now = new Date();
    var opts = { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
    var timeStr = new Intl.DateTimeFormat('id-ID', opts).format(now);
    document.getElementById('big-clock').textContent = timeStr;

    var dateOpts = { timeZone: 'Asia/Jakarta', weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    var dateStr = new Intl.DateTimeFormat('id-ID', dateOpts).format(now);
    document.getElementById('big-date').textContent = dateStr;
}

function updateNowPlaying() {
    ajax('{{ route("studio.nowplaying") }}', {}, function(err, json) {
        if (json) {
            document.getElementById('np-title').textContent = json.title || 'Offline';
            document.getElementById('np-artist').textContent = json.artist || '';
            document.getElementById('listener-count').innerHTML = '<i class="fas fa-headphones mr-1"></i> ' + (json.listeners || 0);
        }
    });
}

updateClock();
setInterval(updateClock, 1000);
setInterval(updateNowPlaying, 10000);
</script>
@endpush
