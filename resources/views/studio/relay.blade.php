@extends('studio.layout')
@section('title', 'Relay Jaringan')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Config --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fas fa-gear text-slate-400"></i> Konfigurasi Relay
        </h3>
        <form id="relay-form" class="space-y-4">
            <div class="flex items-center gap-3">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="r-is-source" class="sr-only peer" {{ $station->is_relay_source ? 'checked' : '' }}>
                    <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:bg-blue-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all"></div>
                </label>
                <span class="text-sm font-medium text-slate-700">Jadikan sumber relay</span>
            </div>
            <p class="text-xs text-slate-400">Jika diaktifkan, stasiun ini bisa disiarkan ke stasiun lain dalam jaringan.</p>

            <div id="relay-details" class="space-y-4 {{ $station->is_relay_source ? '' : 'hidden' }}">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Hari Relay</label>
                    <select id="r-day" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="monday" {{ $station->relay_day === 'monday' ? 'selected' : '' }}>Senin</option>
                        <option value="tuesday" {{ $station->relay_day === 'tuesday' ? 'selected' : '' }}>Selasa</option>
                        <option value="wednesday" {{ $station->relay_day === 'wednesday' ? 'selected' : '' }}>Rabu</option>
                        <option value="thursday" {{ $station->relay_day === 'thursday' ? 'selected' : '' }}>Kamis</option>
                        <option value="friday" {{ $station->relay_day === 'friday' ? 'selected' : '' }}>Jumat</option>
                        <option value="saturday" {{ $station->relay_day === 'saturday' ? 'selected' : '' }}>Sabtu</option>
                        <option value="sunday" {{ $station->relay_day === 'sunday' ? 'selected' : '' }}>Minggu</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jam Relay</label>
                        <input type="time" id="r-time" value="{{ $station->relay_time ? substr($station->relay_time, 0, 5) : '18:00' }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Durasi (menit)</label>
                        <input type="number" id="r-duration" value="{{ $station->relay_duration ?? 120 }}" min="15" max="480" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">Simpan</button>
        </form>
    </div>

    {{-- Target Stations --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fas fa-tower-broadcast text-slate-400"></i> Stasiun Jaringan
        </h3>
        <div class="space-y-3">
            @foreach ($relayTargets as $target)
            <div class="flex items-center gap-3 p-3 rounded-lg border border-slate-100 hover:border-slate-200 transition">
                <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center">
                    <i class="fas fa-tower-cell text-slate-400 text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-sm text-slate-900">{{ $target->name }}</p>
                    <p class="text-xs text-slate-400">{{ $target->domain }}</p>
                </div>
                <span class="text-xs px-2 py-1 rounded-full {{ $target->is_relay_source ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                    {{ $target->is_relay_source ? 'Sumber Relay' : 'Penerima' }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Relay Logs --}}
<div class="mt-6 bg-white rounded-xl border border-slate-200 p-5">
    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
        <i class="fas fa-clock-rotate-left text-slate-400"></i> Riwayat Relay
    </h3>
    @if ($relayLogs->isEmpty())
    <div class="text-center py-8 text-slate-400 text-sm">
        <i class="fas fa-tower-broadcast text-3xl mb-2 block text-slate-300"></i>
        Belum ada riwayat relay
    </div>
    @else
    <div class="space-y-2">
        @foreach ($relayLogs as $log)
        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 text-sm">
            <div class="w-2 h-2 rounded-full
                @if($log->status === 'completed') bg-emerald-500
                @elseif($log->status === 'active') bg-amber-500
                @elseif($log->status === 'failed') bg-red-500
                @else bg-slate-300
                @endif">
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-slate-900">
                    {{ $log->sourceStation?->name }} → {{ $log->targetStation?->name }}
                </p>
                <p class="text-xs text-slate-400">
                    {{ $log->started_at ? $log->started_at->format('d M Y H:i') : 'Dijadwalkan' }}
                    @if ($log->listener_peak)
                    · {{ $log->listener_peak }} pendengar
                    @endif
                </p>
            </div>
            <span class="text-xs font-medium px-2 py-1 rounded-full
                @if($log->status === 'completed') bg-emerald-100 text-emerald-600
                @elseif($log->status === 'active') bg-amber-100 text-amber-600
                @elseif($log->status === 'failed') bg-red-100 text-red-600
                @else bg-slate-100 text-slate-500
                @endif">{{ $log->status }}</span>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('r-is-source').addEventListener('change', function() {
    document.getElementById('relay-details').classList.toggle('hidden', !this.checked);
});

document.getElementById('relay-form').addEventListener('submit', function(e) {
    e.preventDefault();
    var data = {
        is_relay_source: document.getElementById('r-is-source').checked,
        relay_day: document.getElementById('r-day').value,
        relay_time: document.getElementById('r-time').value,
        relay_duration: parseInt(document.getElementById('r-duration').value),
    };
    ajax('{{ route("studio.relay.toggle") }}', { method: 'POST', data: data }, function(err, json) {
        if (err) { toast('Gagal simpan', 'error'); return; }
        toast('Konfigurasi relay disimpan!');
    });
});
</script>
@endpush
