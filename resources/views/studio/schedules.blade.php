@extends('studio.layout')
@section('title', 'Jadwal Siaran')
@section('content')
<div class="bg-white rounded-xl border border-slate-200 p-5">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
            <i class="fas fa-calendar-week text-blue-500"></i> Jadwal Mingguan
        </h3>
        <button onclick="showScheduleModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition flex items-center gap-1.5">
            <i class="fas fa-plus"></i> Tambah Acara
        </button>
    </div>

    {{-- Calendar Grid --}}
    @php $days = ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu']; @endphp
    <div class="overflow-x-auto">
        <div class="grid grid-cols-7 gap-2 min-w-[700px]">
            @foreach ($days as $key => $label)
            <div class="text-center text-xs font-bold text-slate-500 uppercase tracking-wider py-2">{{ $label }}</div>
            @endforeach
            @foreach ($days as $key => $label)
            <div class="min-h-[200px] bg-slate-50 rounded-lg p-2 space-y-1">
                @php $daySchedules = $schedules->where('day_of_week', $key); @endphp
                @forelse ($daySchedules as $s)
                <div class="schedule-block p-2 rounded-lg text-xs cursor-pointer hover:opacity-80 transition relative group" style="background: {{ $s->color }}15; border-left: 3px solid {{ $s->color }}" onclick="editSchedule({{ $s->id }})">
                    <p class="font-semibold text-slate-900 truncate">{{ $s->name }}</p>
                    <p class="text-slate-500">{{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }}</p>
                    <span class="text-[10px] font-medium
                        @if($s->show_type === 'live_dj') text-red-500
                        @elseif($s->show_type === 'relay') text-purple-500
                        @else text-blue-500
                        @endif">{{ str_replace('_', ' ', $s->show_type) }}</span>
                    <button onclick="event.stopPropagation();deleteSchedule({{ $s->id }})" class="absolute top-1 right-1 text-slate-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition"><i class="fas fa-xmark text-xs"></i></button>
                </div>
                @empty
                <div class="text-center text-slate-300 text-[10px] py-4">-</div>
                @endforelse
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Schedule Modal --}}
<div id="schedule-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="if(event.target===this)hideScheduleModal()">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 id="modal-title" class="font-bold text-slate-900">Tambah Acara</h3>
            <button onclick="hideScheduleModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
        </div>
        <form id="schedule-form" class="p-5 space-y-4">
            <input type="hidden" id="schedule-id">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Nama Acara *</label>
                <input type="text" id="s-name" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Deskripsi</label>
                <textarea id="s-description" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Hari *</label>
                    <select id="s-day" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        @foreach ($days as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tipe *</label>
                    <select id="s-type" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none" onchange="toggleScheduleFields()">
                        <option value="playlist">Playlist</option>
                        <option value="live_dj">Live DJ</option>
                        <option value="relay">Relay</option>
                        <option value="podcast">Podcast</option>
                        <option value="automation">Automation</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Jam Mulai *</label>
                    <input type="time" id="s-start" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Jam Selesai *</label>
                    <input type="time" id="s-end" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <div id="s-playlist-field">
                <label class="block text-xs font-medium text-slate-600 mb-1">Playlist</label>
                <select id="s-playlist" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Pilih Playlist</option>
                    @foreach ($playlists as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->period }})</option>
                    @endforeach
                </select>
            </div>
            <div id="s-relay-field" class="hidden">
                <label class="block text-xs font-medium text-slate-600 mb-1">Sumber Relay</label>
                <select id="s-relay-source" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Pilih Stasiun Sumber</option>
                    @foreach ($stations as $st)
                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Warna</label>
                <input type="color" id="s-color" value="#3B82F6" class="w-full h-10 rounded-lg border border-slate-200 cursor-pointer">
            </div>
            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">Simpan</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleScheduleFields() {
    var type = document.getElementById('s-type').value;
    document.getElementById('s-playlist-field').classList.toggle('hidden', type === 'relay');
    document.getElementById('s-relay-field').classList.toggle('hidden', type !== 'relay');
}

function showScheduleModal(data) {
    data = data || {};
    document.getElementById('modal-title').textContent = data.id ? 'Edit Acara' : 'Tambah Acara';
    document.getElementById('schedule-id').value = data.id || '';
    document.getElementById('s-name').value = data.name || '';
    document.getElementById('s-description').value = data.description || '';
    document.getElementById('s-day').value = data.day || 'monday';
    document.getElementById('s-type').value = data.type || 'playlist';
    document.getElementById('s-start').value = data.start || '';
    document.getElementById('s-end').value = data.end || '';
    document.getElementById('s-playlist').value = data.playlist_id || '';
    document.getElementById('s-relay-source').value = data.relay_source || '';
    document.getElementById('s-color').value = data.color || '#3B82F6';
    toggleScheduleFields();
    document.getElementById('schedule-modal').classList.remove('hidden');
}
function hideScheduleModal() { document.getElementById('schedule-modal').classList.add('hidden'); }

document.getElementById('schedule-form').addEventListener('submit', function(e) {
    e.preventDefault();
    var id = document.getElementById('schedule-id').value;
    var data = {
        name: document.getElementById('s-name').value,
        description: document.getElementById('s-description').value,
        day_of_week: document.getElementById('s-day').value,
        show_type: document.getElementById('s-type').value,
        start_time: document.getElementById('s-start').value,
        end_time: document.getElementById('s-end').value,
        playlist_id: document.getElementById('s-playlist').value || null,
        relay_source_station_id: document.getElementById('s-relay-source').value || null,
        color: document.getElementById('s-color').value,
    };
    var url = '{{ route("studio.schedules.store") }}';
    var method = 'POST';
    if (id) { url = '{{ url("manage/schedules") }}/' + id; method = 'PUT'; }

    ajax(url, { method: method, data: data }, function(err, json) {
        if (err) { toast('Gagal simpan', 'error'); return; }
        toast('Acara disimpan!');
        hideScheduleModal();
        setTimeout(function() { location.reload(); }, 500);
    });
});

function editSchedule(id) {
    ajax('{{ route("studio.schedules.json") }}', {}, function(err, schedules) {
        var s = schedules.find(function(x) { return x.id === id; });
        if (s) showScheduleModal({
            id: id, name: s.title, description: s.description,
            day: s.day, type: s.show_type, start: s.start, end: s.end,
            color: s.color
        });
    });
}

function deleteSchedule(id) {
    confirmHapus('Hapus acara ini?', function() {
        ajax('{{ url("manage/schedules") }}/' + id, { method: 'DELETE' }, function(err) {
            if (err) { toast('Gagal hapus', 'error'); return; }
            toast('Acara dihapus!');
            location.reload();
        });
    });
}
</script>
@endpush
