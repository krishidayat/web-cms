@extends('studio.layout')
@section('title', 'Bank Lagu')
@section('content')
            <select id="genre-filter" class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Genre</option>
            </select>
        </div>
        <button onclick="showUploadModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition flex items-center gap-1.5">
            <i class="fas fa-upload"></i> Upload
        </button>
        <button onclick="showBulkUploadModal()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-medium transition flex items-center gap-1.5">
            <i class="fas fa-cloud-arrow-up"></i> Import Banyak
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-5 py-3 font-medium">Judul</th>
                    <th class="text-left px-5 py-3 font-medium">Artis</th>
                    <th class="text-left px-5 py-3 font-medium hidden md:table-cell">Album</th>
                    <th class="text-left px-5 py-3 font-medium hidden md:table-cell">Genre</th>
                    <th class="text-center px-5 py-3 font-medium hidden sm:table-cell">Durasi</th>
                    <th class="text-right px-5 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody id="tracks-tbody" class="divide-y divide-slate-100">
                @forelse ($tracks as $track)
                <tr class="hover:bg-slate-50 transition track-row" data-id="{{ $track->id }}">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2.5">
                            <button onclick="playPreview('{{ asset('storage/' . $track->file_path) }}', '{{ $track->title }}', '{{ $track->artist ?? '' }}')" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-100 flex items-center justify-center transition">
                                <i class="fas fa-play text-xs"></i>
                            </button>
                            <div>
                                <p class="font-medium text-slate-900">{{ $track->title }}</p>
                                <p class="text-xs text-slate-400 md:hidden">{{ $track->artist }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 text-slate-600 hidden md:table-cell">{{ $track->artist }}</td>
                    <td class="px-5 py-3.5 text-slate-500 hidden md:table-cell">{{ $track->album ?? '-' }}</td>
                    <td class="px-5 py-3.5 hidden md:table-cell">
                        @if ($track->genre)
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-600">{{ $track->genre }}</span>
                        @else
                        <span class="text-slate-300">-</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center text-slate-500 hidden sm:table-cell">{{ $track->duration ? gmdate('i:s', $track->duration) : '-' }}</td>
                    <td class="px-5 py-3.5 text-right">
                        <button onclick="editTrack({{ $track->id }})" class="text-slate-400 hover:text-blue-500 transition mr-2"><i class="fas fa-pen"></i></button>
                        <button onclick="deleteTrack({{ $track->id }})" class="text-slate-400 hover:text-red-500 transition"><i class="fas fa-trash-can"></i></button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                        <i class="fas fa-music text-3xl mb-2 block text-slate-300"></i>
                        Belum ada lagu. Upload lagu pertama!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($tracks->hasPages())
    <div class="p-5 border-t border-slate-100">{{ $tracks->links() }}</div>
    @endif
</div>

{{-- Preview Player --}}
<div id="preview-bar" class="hidden fixed bottom-0 left-0 right-0 bg-slate-900 text-white px-4 py-3 z-50 flex items-center gap-4">
    <button onclick="stopPreview()" class="text-slate-400 hover:text-white"><i class="fas fa-xmark text-lg"></i></button>
    <button id="preview-play-btn" onclick="togglePreviewPlay()" class="w-10 h-10 rounded-full bg-blue-500 hover:bg-blue-600 flex items-center justify-center"><i id="preview-icon" class="fas fa-pause text-sm"></i></button>
    <div class="flex-1 min-w-0">
        <p id="preview-title" class="text-sm font-medium truncate">-</p>
        <div class="flex items-center gap-2 mt-1">
            <span id="preview-current" class="text-xs text-slate-400">0:00</span>
            <div class="flex-1 h-1 bg-slate-700 rounded-full overflow-hidden">
                <div id="preview-progress" class="h-full bg-blue-500 rounded-full transition-all" style="width: 0%"></div>
            </div>
            <span id="preview-duration" class="text-xs text-slate-400">0:00</span>
        </div>
    </div>
</div>

{{-- Upload Modal --}}
<div id="upload-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="if(event.target===this)hideUploadModal()">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Upload Lagu Baru</h3>
            <button onclick="hideUploadModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
        </div>
        <form id="upload-form" class="p-5 space-y-4" enctype="multipart/form-data">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">File Audio *</label>
                <input type="file" name="audio_file" accept="audio/*" required class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Judul *</label>
                    <input type="text" name="title" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Artis</label>
                    <input type="text" name="artist" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Album</label>
                    <input type="text" name="album" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Genre</label>
                    <input type="text" name="genre" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <div id="upload-progress" class="hidden">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                    <span>Mengupload...</span>
                    <span id="upload-progress-pct">0%</span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-2">
                    <div id="upload-progress-bar" class="bg-blue-500 h-2 rounded-full transition-all" style="width: 0%"></div>
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                <i class="fas fa-cloud-arrow-up"></i> Upload
            </button>
        </form>
    </div>
</div>

{{-- Bulk Upload Modal --}}
<div id="bulk-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="if(event.target===this)hideBulkUploadModal()">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Import Banyak Lagu</h3>
            <button onclick="hideBulkUploadModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
        </div>
        <div class="p-5 space-y-4">
            <div id="drop-zone" class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition">
                <i class="fas fa-cloud-arrow-up text-4xl text-slate-300 mb-3 block"></i>
                <p class="text-sm font-medium text-slate-600">Seret file MP3 ke sini</p>
                <p class="text-xs text-slate-400 mt-1">atau klik untuk pilih file</p>
                <input type="file" id="bulk-file-input" accept="audio/*" multiple class="hidden">
            </div>

            <div id="bulk-file-list" class="hidden space-y-2 max-h-60 overflow-y-auto scrollbar-thin"></div>

            <div id="bulk-progress" class="hidden space-y-2">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span id="bulk-progress-label">0 / 0 file</span>
                    <span id="bulk-progress-pct">0%</span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                    <div id="bulk-progress-bar" class="bg-emerald-500 h-3 rounded-full transition-all flex items-center justify-center text-[10px] text-white font-bold" style="width: 0%">0%</div>
                </div>
                <div id="bulk-result" class="text-sm"></div>
            </div>

            <button id="bulk-start-btn" disabled onclick="startBulkUpload()" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                <i class="fas fa-cloud-arrow-up"></i> Import <span id="bulk-count">0</span> File
            </button>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="edit-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="if(event.target===this)hideEditModal()">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Edit Metadata</h3>
            <button onclick="hideEditModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
        </div>
        <form id="edit-form" class="p-5 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-id">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Judul *</label>
                    <input type="text" id="edit-title" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Artis</label>
                    <input type="text" id="edit-artist" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Album</label>
                    <input type="text" id="edit-album" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Genre</label>
                    <input type="text" id="edit-genre" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tahun</label>
                    <input type="number" id="edit-year" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Track #</label>
                    <input type="number" id="edit-track-number" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">BPM</label>
                    <input type="number" step="0.1" id="edit-bpm" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">Simpan</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('search-input').addEventListener('input', function() {
    filterTracks();
});
document.getElementById('genre-filter').addEventListener('change', function() {
    filterTracks();
});

function filterTracks() {
    var q = document.getElementById('search-input').value.toLowerCase();
    var g = document.getElementById('genre-filter').value;
    document.querySelectorAll('.track-row').forEach(function(row) {
        var title = row.querySelector('td:first-child .font-medium').textContent.toLowerCase();
        var artist = row.querySelectorAll('td')[1]?.textContent.toLowerCase() || '';
        var match = (!q || title.includes(q) || artist.includes(q));
        if (g) match = false;
        row.style.display = match ? '' : 'none';
    });
}
    var m = Math.floor(t / 60);
    var s = Math.floor(t % 60);
    return m + ':' + (s < 10 ? '0' : '') + s;
}

function showUploadModal() { document.getElementById('upload-modal').classList.remove('hidden'); }
function hideUploadModal() { document.getElementById('upload-modal').classList.add('hidden'); }

document.getElementById('upload-form').addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var btn = form.querySelector('button[type=submit]');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
    document.getElementById('upload-progress').classList.remove('hidden');

    var formData = new FormData(form);
    var xhr = new XMLHttpRequest();
    xhr.upload.onprogress = function(e) {
        if (e.lengthComputable) {
            var pct = Math.round((e.loaded / e.total) * 100);
            document.getElementById('upload-progress-bar').style.width = pct + '%';
            document.getElementById('upload-progress-pct').textContent = pct + '%';
        }
    };
    xhr.onload = function() {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-cloud-arrow-up"></i> Upload';
        if (xhr.status === 200) {
            toast('Lagu berhasil diupload!');
            setTimeout(function() { location.reload(); }, 1000);
        } else {
            try { var j = JSON.parse(xhr.responseText); toast(j.message || 'Gagal upload', 'error'); }
            catch(e) { toast('Gagal upload (HTTP ' + xhr.status + ')', 'error'); }
        }
    };
    xhr.onerror = function() { btn.disabled = false; btn.innerHTML = '<i class="fas fa-cloud-arrow-up"></i> Upload'; toast('Network error', 'error'); };
    xhr.open('POST', '{{ route("studio.tracks.upload") }}');
    xhr.send(formData);
});

function editTrack(id) {
    var row = document.querySelector('.track-row[data-id="' + id + '"]');
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-title').value = row.querySelector('.font-medium').textContent;
    document.getElementById('edit-artist').value = row.querySelectorAll('td')[1]?.textContent.trim() || '';
    document.getElementById('edit-album').value = row.querySelectorAll('td')[2]?.textContent.trim() || '';
    document.getElementById('edit-modal').classList.remove('hidden');
}

function hideEditModal() { document.getElementById('edit-modal').classList.add('hidden'); }

document.getElementById('edit-form').addEventListener('submit', function(e) {
    e.preventDefault();
    var id = document.getElementById('edit-id').value;
    var data = {
        title: document.getElementById('edit-title').value,
        artist: document.getElementById('edit-artist').value,
        album: document.getElementById('edit-album').value,
    };
    ajax('{{ url("manage/tracks") }}/' + id, { method: 'PUT', data: data }, function(err, json) {
        if (err) { toast('Gagal update', 'error'); return; }
        toast('Metadata diperbarui!');
        hideEditModal();
        setTimeout(function() { location.reload(); }, 800);
    });
});

function deleteTrack(id) {
    confirmHapus('Hapus lagu ini?', function() {
        ajax('{{ url("manage/tracks") }}/' + id, { method: 'DELETE' }, function(err, json) {
            if (err) { toast('Gagal hapus', 'error'); return; }
            toast('Lagu dihapus!');
            document.querySelector('.track-row[data-id="' + id + '"]')?.remove();
        });
    });
}

// Load genres
ajax('{{ route("studio.genres") }}', {}, function(err, genres) {
    if (genres) {
        var sel = document.getElementById('genre-filter');
        genres.forEach(function(g) {
            var opt = document.createElement('option');
            opt.value = g;
            opt.textContent = g;
            sel.appendChild(opt);
        });
    }
});

// ── Bulk Upload ─────────────────────────────────

var bulkFiles = [];

function showBulkUploadModal() {
    bulkFiles = [];
    document.getElementById('bulk-file-list').classList.add('hidden');
    document.getElementById('bulk-file-list').innerHTML = '';
    document.getElementById('bulk-start-btn').disabled = true;
    document.getElementById('bulk-count').textContent = '0';
    document.getElementById('bulk-progress').classList.add('hidden');
    document.getElementById('bulk-result').innerHTML = '';
    document.getElementById('bulk-modal').classList.remove('hidden');
}

function hideBulkUploadModal() {
    document.getElementById('bulk-modal').classList.add('hidden');
}

var dropZone = document.getElementById('drop-zone');
var fileInput = document.getElementById('bulk-file-input');

dropZone.addEventListener('click', function() { fileInput.click(); });
dropZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    dropZone.classList.add('border-blue-500', 'bg-blue-50');
});
dropZone.addEventListener('dragleave', function() {
    dropZone.classList.remove('border-blue-500', 'bg-blue-50');
});
dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.classList.remove('border-blue-500', 'bg-blue-50');
    handleBulkFiles(e.dataTransfer.files);
});
fileInput.addEventListener('change', function() {
    handleBulkFiles(this.files);
});

function handleBulkFiles(files) {
    bulkFiles = [];
    var list = document.getElementById('bulk-file-list');
    list.innerHTML = '';
    list.classList.remove('hidden');

    for (var i = 0; i < files.length; i++) {
        var f = files[i];
        if (!f.name.match(/\.(mp3|wav|ogg|aac|flac)$/i)) continue;
        bulkFiles.push(f);
        var div = document.createElement('div');
        div.className = 'flex items-center gap-3 p-2 rounded-lg bg-slate-50 text-sm';
        div.innerHTML = '<i class="fas fa-file-audio text-emerald-500"></i><span class="flex-1 truncate">' + f.name + '</span><span class="text-slate-400 text-xs">' + Math.round(f.size/1024) + ' KB</span>';
        list.appendChild(div);
    }

    document.getElementById('bulk-count').textContent = bulkFiles.length;
    document.getElementById('bulk-start-btn').disabled = bulkFiles.length === 0;
}

function startBulkUpload() {
    if (bulkFiles.length === 0) return;

    var btn = document.getElementById('bulk-start-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengimport...';

    var prog = document.getElementById('bulk-progress');
    prog.classList.remove('hidden');
    var bar = document.getElementById('bulk-progress-bar');
    var label = document.getElementById('bulk-progress-label');
    var pct = document.getElementById('bulk-progress-pct');
    var result = document.getElementById('bulk-result');

    var formData = new FormData();
    for (var i = 0; i < bulkFiles.length; i++) {
        formData.append('audio_files[]', bulkFiles[i]);
    }

    var xhr = new XMLHttpRequest();
    xhr.upload.onprogress = function(e) {
        if (e.lengthComputable) {
            var pc = Math.round((e.loaded / e.total) * 100);
            bar.style.width = pc + '%';
            bar.textContent = pc + '%';
            pct.textContent = pc + '%';
            label.textContent = 'Mengupload... ' + (e.loaded / (1024*1024)).toFixed(1) + ' MB / ' + (e.total / (1024*1024)).toFixed(1) + ' MB';
        }
    };
    xhr.onload = function() {
        if (xhr.status === 200) {
            var json = JSON.parse(xhr.responseText);
            var msg = '<span class="text-emerald-600 font-semibold"><i class=\"fas fa-check-circle\"></i> ' + json.imported + ' lagu berhasil diimport!</span>';
            if (json.errors && json.errors.length) {
                msg += '<div class=\"text-red-500 text-xs mt-2\">' + json.errors.join('<br>') + '</div>';
            }
            result.innerHTML = msg;
            btn.innerHTML = '<i class=\"fas fa-check\"></i> Selesai';
            bar.style.width = '100%';
            bar.textContent = '100%';
            setTimeout(function() { location.reload(); }, 2000);
        } else {
            result.innerHTML = '<span class=\"text-red-500\">Gagal: HTTP ' + xhr.status + '</span>';
            btn.disabled = false;
            btn.innerHTML = '<i class=\"fas fa-cloud-arrow-up\"></i> Import ' + bulkFiles.length + ' File';
        }
    };
    xhr.onerror = function() {
        result.innerHTML = '<span class=\"text-red-500\">Network error</span>';
        btn.disabled = false;
        btn.innerHTML = '<i class=\"fas fa-cloud-arrow-up\"></i> Import ' + bulkFiles.length + ' File';
    };
    xhr.open('POST', '{{ route("studio.tracks.bulk-upload") }}');
    xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name=csrf-token]').content);
    xhr.send(formData);
}
</script>
@endpush
