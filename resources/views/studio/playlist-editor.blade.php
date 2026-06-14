@extends('studio.layout')
@section('title', 'Edit Playlist: ' . $playlist->name)
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Library (source) --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl border border-slate-200 p-4 sticky top-6">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3">Bank Lagu</h3>
            <input type="text" id="library-search" placeholder="Cari lagu..." class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm mb-3 focus:ring-2 focus:ring-blue-500 outline-none">
            <div id="library-list" class="space-y-1 max-h-[60vh] overflow-y-auto scrollbar-thin">
                @foreach ($library as $track)
                <div class="library-item flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 cursor-pointer transition text-sm" data-id="{{ $track->id }}" data-title="{{ strtolower($track->title) }}" data-artist="{{ strtolower($track->artist ?? '') }}" onclick="addToPlaylist({{ $track->id }})">
                    <i class="fas fa-grip-lines text-slate-300 text-xs"></i>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-slate-700 truncate">{{ $track->title }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $track->artist ?? '-' }} · {{ $track->duration ? gmdate('i:s', $track->duration) : '-' }}</p>
                    </div>
                    <i class="fas fa-plus text-blue-400 text-xs opacity-0 group-hover:opacity-100"></i>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Playlist (target) --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-slate-200">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-900">{{ $playlist->name }}</h2>
                    <p class="text-xs text-slate-400">{{ $playlist->description }}</p>
                </div>
                <span id="item-count" class="text-xs text-slate-500">{{ $items->count() }} lagu</span>
            </div>
            <div id="playlist-items" class="divide-y divide-slate-100">
                @forelse ($items as $item)
                <div class="playlist-item flex items-center gap-3 p-3 hover:bg-slate-50 transition" data-id="{{ $item->id }}">
                    <i class="fas fa-grip-vertical text-slate-300 cursor-grab handle"></i>
                    <button onclick="previewItem('{{ asset('storage/' . $item->audio_file) }}')" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-100 flex items-center justify-center transition">
                        <i class="fas fa-play text-xs"></i>
                    </button>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-sm text-slate-900">{{ $item->title }}</p>
                        <p class="text-xs text-slate-400">{{ $item->artist ?? '-' }}</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $item->duration ? gmdate('i:s', $item->duration) : '-' }}</span>
                    <button onclick="removeItem({{ $item->id }})" class="text-slate-300 hover:text-red-500 transition"><i class="fas fa-xmark"></i></button>
                </div>
                @empty
                <div class="p-8 text-center text-slate-400 text-sm">
                    <i class="fas fa-arrow-left text-2xl mb-2 block text-slate-300"></i>
                    Seret lagu dari Bank Lagu ke sini
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Preview --}}
<div id="preview-bar" class="hidden fixed bottom-0 left-0 right-0 bg-slate-900 text-white px-4 py-3 z-50 flex items-center gap-4">
    <button onclick="stopPreview()" class="text-slate-400 hover:text-white"><i class="fas fa-xmark text-lg"></i></button>
    <button onclick="togglePreview()" class="w-10 h-10 rounded-full bg-blue-500 hover:bg-blue-600 flex items-center justify-center"><i id="preview-icon" class="fas fa-pause text-sm"></i></button>
    <span id="preview-label" class="text-sm">Preview</span>
</div>
@endsection

@push('scripts')
<script>
var audio = new Audio();

// SortableJS for drag-drop reorder
var el = document.getElementById('playlist-items');
if (el) {
    Sortable.create(el, {
        handle: '.handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        dragClass: 'sortable-drag',
        onEnd: function() {
            saveOrder();
        }
    });
}

function saveOrder() {
    var items = [];
    document.querySelectorAll('.playlist-item').forEach(function(el, i) {
        items.push({ id: parseInt(el.dataset.id), sort_order: i + 1 });
    });
    ajax('{{ route("studio.playlist.reorder", $playlist) }}', {
        method: 'POST',
        data: { items: items }
    }, function(err) {
        if (err) toast('Gagal menyimpan urutan', 'error');
    });
    document.getElementById('item-count').textContent = items.length + ' lagu';
}

function addToPlaylist(trackId) {
    ajax('{{ route("studio.playlist.items.add", $playlist) }}', {
        method: 'POST',
        data: { audio_track_id: trackId }
    }, function(err, json) {
        if (err) { toast('Gagal menambah', 'error'); return; }
        toast('Lagu ditambahkan!');
        location.reload();
    });
}

function removeItem(id) {
    confirmHapus('Hapus dari playlist?', function() {
        ajax('{{ url("manage/playlist-items") }}/' + id, { method: 'DELETE' }, function(err) {
            if (err) { toast('Gagal hapus', 'error'); return; }
            document.querySelector('.playlist-item[data-id="' + id + '"]')?.remove();
            saveOrder();
            toast('Lagu dihapus!');
        });
    });
}

function previewItem(url) {
    document.getElementById('preview-bar').classList.remove('hidden');
    audio.src = url;
    audio.load();
    audio.play();
    document.getElementById('preview-icon').className = 'fas fa-pause text-sm';
}

function togglePreview() {
    if (audio.paused) { audio.play(); document.getElementById('preview-icon').className = 'fas fa-pause text-sm'; }
    else { audio.pause(); document.getElementById('preview-icon').className = 'fas fa-play text-sm'; }
}

function stopPreview() { audio.pause(); audio.src = ''; document.getElementById('preview-bar').classList.add('hidden'); }

// Library search
document.getElementById('library-search')?.addEventListener('input', function() {
    var q = this.value.toLowerCase();
    document.querySelectorAll('.library-item').forEach(function(el) {
        var match = el.dataset.title.includes(q) || el.dataset.artist.includes(q);
        el.style.display = match ? '' : 'none';
    });
});
</script>
@endpush
