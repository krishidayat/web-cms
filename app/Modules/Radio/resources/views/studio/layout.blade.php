<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Studio') — {{ $station?->name ?? 'KBRBaik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background:#242424;color:#efefef; }
        .sortable-ghost { opacity: 0.4; background: #e2e8f0 !important; }
        .sortable-chosen { background: #dbeafe !important; }
        .sortable-drag { opacity: 0.8; transform: rotate(2deg); }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 2px; }
        @keyframes pulse-dot { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }
        .station-switcher { scrollbar-width: thin; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex bg-[#242424] text-[#efefef]">
    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-[#111] text-white transform -translate-x-full md:translate-x-0 transition-transform duration-200 flex flex-col border-r border-[#2a2a2a]">
        <div class="h-14 flex items-center px-4 border-b border-[#2a2a2a]">
            <a href="{{ route('studio.dashboard') }}" class="flex items-center gap-2">
                <span class="font-bold text-sm text-[#ff5d1a]">mic Studio</span>
            </a>
        </div>

        <div class="px-3 pt-3">
            <label class="text-[10px] uppercase tracking-wider text-[#666] font-semibold px-3 mb-1 block">Stasiun Aktif</label>
            <select id="station-sidebar-select" onchange="switchStation(this.value)" class="w-full bg-[#1a1a1a] text-white text-sm rounded px-3 py-2 border border-[#333] outline-none cursor-pointer">
                @php $allStations = \App\Models\Station::where('is_active', true)->orderBy('name')->get(); @endphp
                @foreach ($allStations as $s)
                <option value="{{ $s->id }}" {{ $s->id === $station->id ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <nav class="flex-1 overflow-y-auto scrollbar-thin py-3 px-2 space-y-0.5 mt-2">
            <a href="{{ route('studio.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded text-sm transition {{ request()->routeIs('studio.dashboard') ? 'bg-[#1a1a1a] text-white border-l-2 border-[#ff5d1a]' : 'text-[#aaa] hover:bg-[#1a1a1a] hover:text-[#efefef] border-l-2 border-transparent' }}">
                <i class="fas fa-chart-simple w-4 text-center text-xs"></i> Dashboard
            </a>
            <a href="{{ route('studio.rundown') }}" class="flex items-center gap-3 px-3 py-2 rounded text-sm transition {{ request()->routeIs('studio.rundown') ? 'bg-[#1a1a1a] text-white border-l-2 border-[#ff5d1a]' : 'text-[#aaa] hover:bg-[#1a1a1a] hover:text-[#efefef] border-l-2 border-transparent' }}">
                <i class="fas fa-timeline w-4 text-center text-xs"></i> Rundown
            </a>
            <a href="{{ route('studio.tracks') }}" class="flex items-center gap-3 px-3 py-2 rounded text-sm transition {{ request()->routeIs('studio.tracks*') ? 'bg-[#1a1a1a] text-white border-l-2 border-[#ff5d1a]' : 'text-[#aaa] hover:bg-[#1a1a1a] hover:text-[#efefef] border-l-2 border-transparent' }}">
                <i class="fas fa-music w-4 text-center text-xs"></i> Bank Lagu
            </a>
            <a href="{{ route('studio.playlists') }}" class="flex items-center gap-3 px-3 py-2 rounded text-sm transition {{ request()->routeIs('studio.playlist*') ? 'bg-[#1a1a1a] text-white border-l-2 border-[#ff5d1a]' : 'text-[#aaa] hover:bg-[#1a1a1a] hover:text-[#efefef] border-l-2 border-transparent' }}">
                <i class="fas fa-list w-4 text-center text-xs"></i> Playlist
            </a>
            <a href="{{ route('studio.schedules') }}" class="flex items-center gap-3 px-3 py-2 rounded text-sm transition {{ request()->routeIs('studio.schedule*') ? 'bg-[#1a1a1a] text-white border-l-2 border-[#ff5d1a]' : 'text-[#aaa] hover:bg-[#1a1a1a] hover:text-[#efefef] border-l-2 border-transparent' }}">
                <i class="fas fa-calendar-days w-4 text-center text-xs"></i> Jadwal Siaran
            </a>
            <a href="{{ route('studio.relay') }}" class="flex items-center gap-3 px-3 py-2 rounded text-sm transition {{ request()->routeIs('studio.relay*') ? 'bg-[#1a1a1a] text-white border-l-2 border-[#ff5d1a]' : 'text-[#aaa] hover:bg-[#1a1a1a] hover:text-[#efefef] border-l-2 border-transparent' }}">
                <i class="fas fa-tower-broadcast w-4 text-center text-xs"></i> Relay Jaringan
            </a>
            <hr class="border-[#2a2a2a] my-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 rounded text-sm text-[#666] hover:bg-[#1a1a1a] hover:text-[#aaa] transition">
                <i class="fas fa-arrow-left w-4 text-center text-xs"></i> Kembali ke Website
            </a>
        </nav>
        <div class="p-3 border-t border-[#2a2a2a]">
            <div class="flex items-center gap-3 px-3 py-2">
                <div class="w-8 h-8 rounded-full bg-[#333] flex items-center justify-center text-xs font-bold">{{ substr(auth()->user()?->name ?? 'U', 0, 1) }}</div>
                <div class="text-xs">
                    <p class="font-medium text-[#ccc]">{{ auth()->user()?->name ?? 'User' }}</p>
                    <p class="text-[#666]">{{ $station?->name }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden" onclick="toggleSidebar()"></div>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-h-screen">
        {{-- Master Header --}}
        @include('radio::studio.partials.master-header')

        {{-- Toolbar --}}
        <div class="bg-[#3d3d3d] border-b border-[#555] flex items-center justify-between px-4 py-2 flex-shrink-0">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden p-1.5 rounded hover:bg-[#555] text-[#aaa]">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                <h1 class="text-sm font-bold text-white">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-3">
                <select id="station-topbar-select" onchange="switchStation(this.value)" class="text-xs bg-[#1a1a1a] border border-[#444] text-white rounded px-2 py-1.5 outline-none cursor-pointer min-w-[130px]">
                    @foreach ($allStations ?? \App\Models\Station::where('is_active', true)->orderBy('name')->get() as $s)
                    <option value="{{ $s->id }}" {{ $s->id === $station->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
                <button onclick="playStationStream()" class="px-2.5 py-1.5 bg-[#ff5d1a] hover:bg-[#e04e0a] text-white rounded text-xs font-medium transition flex items-center gap-1.5" title="Putar sekarang">
                    <i class="fas fa-play text-xs"></i> Play
                </button>
                <span class="flex items-center gap-1.5 text-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 pulse-dot"></span>
                    <span class="text-[#aaa] text-xs" id="station-name-display">{{ $station?->name }}</span>
                </span>
                @auth
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="text-xs text-[#666] hover:text-[#d40000] transition"><i class="fas fa-right-from-bracket"></i></button>
                </form>
                @endauth
            </div>
        </div>

        {{-- Content --}}
        <main class="flex-1 p-4 md:p-6 overflow-y-auto bg-[#242424]">
            @if (session('success'))
            <div class="mb-4 bg-[#2a2a2a] border border-[#444] text-[#4ade80] px-4 py-3 rounded text-sm flex items-center gap-2">
                <i class="fas fa-check-circle text-[#4ade80]"></i> {{ session('success') }}
            </div>
            @endif
            @if (session('error'))
            <div class="mb-4 bg-[#2a2a2a] border border-[#444] text-[#f87171] px-4 py-3 rounded text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle text-[#f87171]"></i> {{ session('error') }}
            </div>
            @endif
            @yield('content')
        </main>

        {{-- Sticky Player --}}
        <div id="sticky-player" class="hidden fixed bottom-0 left-0 right-0 z-50 bg-[#3d3d3d] text-white border-t border-[#555] px-4 py-3 shadow-2xl">
            <div class="flex items-center gap-3 max-w-7xl mx-auto">
                <button id="sp-play-btn" onclick="spToggle()" class="w-9 h-9 rounded-full bg-[#555] hover:bg-[#666] flex items-center justify-center transition shrink-0">
                    <i id="sp-icon" class="fas fa-play text-xs"></i>
                </button>
                <div class="flex-1 min-w-0">
                    <p id="sp-title" class="text-sm font-medium truncate">-</p>
                    <p id="sp-artist" class="text-xs text-[#aaa] truncate">-</p>
                </div>
                <div class="hidden sm:flex items-center gap-2 flex-1 max-w-xs">
                    <span id="sp-current" class="text-xs text-[#aaa] w-8 text-right">0:00</span>
                    <div class="flex-1 h-1.5 bg-[#1a1a1a] rounded-full overflow-hidden cursor-pointer" onclick="spSeek(event)">
                        <div id="sp-progress" class="h-full bg-[#ff5d1a] rounded-full transition-all" style="width: 0%"></div>
                    </div>
                    <span id="sp-duration" class="text-xs text-[#aaa] w-8">0:00</span>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="spPrev()" class="text-[#666] hover:text-white transition text-xs hidden md:block"><i class="fas fa-backward-step"></i></button>
                    <button onclick="spNext()" class="text-[#666] hover:text-white transition text-xs hidden md:block"><i class="fas fa-forward-step"></i></button>
                    <button onclick="spClose()" class="text-[#666] hover:text-white transition ml-2"><i class="fas fa-xmark"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.toggle('hidden');
    }

    function switchStation(stationId) {
        ajax('{{ route("studio.switch-station") }}', {
            method: 'POST',
            data: { station_id: parseInt(stationId) }
        }, function(err, json) {
            if (err) { toast('Gagal ganti stasiun', 'error'); return; }
            document.getElementById('station-sidebar-select').value = stationId;
            document.getElementById('station-topbar-select').value = stationId;
            document.getElementById('station-name-display').textContent = json.station_name;
            toast('Beralih ke ' + json.station_name);
            // Reload data
            setTimeout(function() { location.reload(); }, 300);
        });
    }

    function toast(msg, type) {
        type = type || 'success';
        var el = document.createElement('div');
        el.className = 'fixed top-4 right-4 z-50 px-4 py-3 rounded shadow-lg text-sm font-medium transition-all duration-300 translate-y-[-100px] opacity-0 ' +
            (type === 'success' ? 'bg-[#ff5d1a] text-white' : 'bg-[#d40000] text-white');
        el.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + ' mr-2"></i>' + msg;
        document.body.appendChild(el);
        setTimeout(function() { el.classList.remove('translate-y-[-100px]', 'opacity-0'); el.classList.add('translate-y-0', 'opacity-100'); }, 10);
        setTimeout(function() { el.classList.remove('translate-y-0', 'opacity-100'); el.classList.add('translate-y-[-100px]', 'opacity-0'); setTimeout(function() { el.remove(); }, 300); }, 3000);
    }

    function ajax(url, opts, cb) {
        opts = opts || {};
        var xhr = new XMLHttpRequest();
        xhr.open(opts.method || 'GET', url);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name=csrf-token]').content);
        if (opts.data && !(opts.data instanceof FormData)) {
            xhr.setRequestHeader('Content-Type', 'application/json');
        }
        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                try { var json = JSON.parse(xhr.responseText); if (cb) cb(null, json); }
                catch(e) { if (cb) cb(new Error('Parse error')); }
            } else {
                if (cb) cb(new Error('HTTP ' + xhr.status));
            }
        };
        xhr.onerror = function() { if (cb) cb(new Error('Network error')); };
        xhr.send(opts.data ? (opts.data instanceof FormData ? opts.data : JSON.stringify(opts.data)) : null);
    }

    function confirmHapus(msg, cb) {
        if (confirm(msg || 'Yakin ingin menghapus?')) cb();
    }

    // ── Sticky Player ─────────────────────────

    var spAudio = new Audio();
    var spStationUrls = {};

    @foreach (\App\Models\Station::where('is_active', true)->get() as $s)
    spStationUrls[{{ $s->id }}] = 'https://radio.kbrbaik.live{{ $s->stream_mount === "/stream" ? "" : "" }}/{{ $s->stream_mount ? ltrim($s->stream_mount, "/") : ($s->slug === "kbrbaik" ? "stream" : $s->slug) }}';
    @endforeach

    function playStationStream() {
        var stationId = document.getElementById('station-topbar-select').value;
        var url = spStationUrls[stationId];
        if (!url) { toast('Stream URL tidak tersedia', 'error'); return; }

        var sel = document.getElementById('station-topbar-select');
        var name = sel.options[sel.selectedIndex].text;

        spAudio.src = url;
        spAudio.load();
        spAudio.play().then(function() {
            document.getElementById('sticky-player').classList.remove('hidden');
            document.getElementById('sp-title').textContent = name + ' (Live)';
            document.getElementById('sp-artist').textContent = 'Streaming...';
            document.getElementById('sp-icon').className = 'fas fa-pause text-xs';
            document.getElementById('sp-progress').style.width = '100%';
            document.getElementById('sp-current').textContent = 'LIVE';
            document.getElementById('sp-duration').textContent = 'LIVE';
        }).catch(function() {
            toast('Gagal memutar stream', 'error');
        });
    }

    function spToggle() {
        if (spAudio.paused) {
            spAudio.play();
            document.getElementById('sp-icon').className = 'fas fa-pause text-xs';
        } else {
            spAudio.pause();
            document.getElementById('sp-icon').className = 'fas fa-play text-xs';
        }
    }

    function spClose() {
        spAudio.pause();
        spAudio.src = '';
        document.getElementById('sticky-player').classList.add('hidden');
    }

    function playPreview(url, title, artist) {
        spAudio.src = url;
        spAudio.load();
        spAudio.play().then(function() {
            document.getElementById('sticky-player').classList.remove('hidden');
            document.getElementById('sp-title').textContent = title || 'Preview';
            document.getElementById('sp-artist').textContent = artist || '';
            document.getElementById('sp-icon').className = 'fas fa-pause text-xs';
            spAudio.ontimeupdate = function() {
                if (spAudio.duration) {
                    var pct = (spAudio.currentTime / spAudio.duration) * 100;
                    document.getElementById('sp-progress').style.width = pct + '%';
                    document.getElementById('sp-current').textContent = formatTime(spAudio.currentTime);
                    document.getElementById('sp-duration').textContent = formatTime(spAudio.duration);
                }
            };
            spAudio.onended = function() {
                document.getElementById('sp-icon').className = 'fas fa-play text-xs';
            };
        }).catch(function() {
            toast('Gagal memutar', 'error');
        });
    }

    function formatTime(t) {
        if (isNaN(t) || !isFinite(t)) return '0:00';
        var m = Math.floor(t / 60);
        var s = Math.floor(t % 60);
        return m + ':' + (s < 10 ? '0' : '') + s;
    }
    </script>
    @stack('scripts')
</body>
</html>
