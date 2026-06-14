<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Musik - {{ $station?->name ?? 'KBRBaik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen flex flex-col">
    <nav class="bg-gray-900 border-b border-gray-800">
        <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-lg font-bold hover:text-white">◀ Kembali</a>
            <span class="text-sm text-gray-400">Galeri Musik {{ $station?->name ?? '' }}</span>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl mx-auto px-4 py-8 w-full">
        @if(session('success'))
        <div class="max-w-md mx-auto mb-6 bg-green-900/50 border border-green-700 text-green-300 px-4 py-3 rounded-xl text-sm text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="max-w-md mx-auto mb-6 bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-xl text-sm text-center">{{ session('error') }}</div>
        @endif
        @if($errors->any())
        <div class="max-w-md mx-auto mb-6 bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-xl text-sm text-center">{{ $errors->first() }}</div>
        @endif

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold">Galeri Musik</h1>
            <p class="text-gray-400 mt-1">{{ $station?->name ?? 'KBRBaik' }}</p>
        </div>

        {{-- Search --}}
        <div class="max-w-md mx-auto mb-8">
            <input id="search" type="text" placeholder="Cari lagu atau artis..."
                class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-green-500">
        </div>

        {{-- Grid --}}
        @if ($items->isEmpty())
        <p class="text-center text-gray-500 py-12">Belum ada lagu di galeri</p>
        @else
        <div id="grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach ($items as $item)
            <div class="music-card bg-gray-900 rounded-xl p-4 border border-gray-800 hover:border-green-700 transition cursor-pointer"
                 data-title="{{ strtolower($item->title) }}" data-artist="{{ strtolower($item->artist ?? '') }}"
                 onclick="playItem({{ $item->id }}, '{{ addslashes($item->title) }}', '{{ addslashes($item->artist ?? '') }}', '{{ asset($item->audio_file) }}')">
                <div class="w-full aspect-square rounded-lg bg-gray-800 flex items-center justify-center mb-3">
                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                </div>
                <p class="font-medium truncate">{{ $item->title }}</p>
                <p class="text-sm text-gray-400 truncate">{{ $item->artist ?? 'Unknown' }}</p>
                @if ($item->duration)
                <p class="text-xs text-gray-600 mt-1">{{ gmdate('i:s', $item->duration) }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Upload button --}}
    <button onclick="openUpload()" class="fixed bottom-20 right-4 z-40 w-14 h-14 rounded-full bg-green-600 hover:bg-green-500 shadow-lg flex items-center justify-center transition">
        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    </button>

    {{-- Upload Modal --}}
    <div id="upload-modal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center" onclick="if(event.target===this)closeUpload()">
        <div class="bg-gray-900 rounded-2xl p-6 w-full max-w-md mx-4 border border-gray-800" onclick="event.stopPropagation()">
            <h3 class="text-xl font-bold mb-4">Upload Lagu</h3>
            <form action="{{ route('musik.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="text" name="title" placeholder="Judul lagu" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-green-500">
                <input type="text" name="artist" placeholder="Artis (opsional)"
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-green-500">
                <input type="file" name="audio_file" accept=".mp3,.wav,.ogg" required
                    class="w-full text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-green-600 file:text-white hover:file:bg-green-500">
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-green-600 hover:bg-green-500 text-white font-medium py-3 rounded-xl transition">Upload</button>
                    <button type="button" onclick="closeUpload()" class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-xl transition">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Player Bar --}}
        <div id="player-bar" class="fixed bottom-0 left-0 right-0 bg-gray-900 border-t border-gray-800 p-4 hidden">
            <div class="max-w-6xl mx-auto flex items-center gap-4">
                <button onclick="togglePlay()" class="w-10 h-10 rounded-full bg-green-600 flex items-center justify-center flex-shrink-0">
                    <svg id="bar-play" class="w-5 h-5 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <svg id="bar-pause" class="w-5 h-5 text-white hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                </button>
                <div class="min-w-0 flex-1">
                    <p id="bar-title" class="text-sm font-medium truncate">-</p>
                    <p id="bar-artist" class="text-xs text-gray-400 truncate">-</p>
                </div>
                <input id="bar-progress" type="range" min="0" max="100" value="0" class="w-32 accent-green-500">
                <span id="bar-time" class="text-xs text-gray-500">0:00</span>
            </div>
        </div>
    </main>

    <audio id="player" preload="none"></audio>

    <script>
        let currentId = null;
        const audio = document.getElementById('player');
        const bar = document.getElementById('player-bar');
        const barTitle = document.getElementById('bar-title');
        const barArtist = document.getElementById('bar-artist');
        const barTime = document.getElementById('bar-time');
        const barProgress = document.getElementById('bar-progress');
        const playIcon = document.getElementById('bar-play');
        const pauseIcon = document.getElementById('bar-pause');
        const searchInput = document.getElementById('search');
        const cards = document.querySelectorAll('.music-card');

        function playItem(id, title, artist, url) {
            currentId = id;
            barTitle.textContent = title;
            barArtist.textContent = artist;
            audio.src = url;
            audio.load();
            audio.play();
            bar.classList.remove('hidden');
            playIcon.classList.add('hidden');
            pauseIcon.classList.remove('hidden');
        }

        function togglePlay() {
            if (audio.paused) { audio.play(); playIcon.classList.add('hidden'); pauseIcon.classList.remove('hidden'); }
            else { audio.pause(); playIcon.classList.remove('hidden'); pauseIcon.classList.add('hidden'); }
        }

        audio.addEventListener('timeupdate', () => {
            if (audio.duration) {
                barProgress.value = (audio.currentTime / audio.duration) * 100;
                barTime.textContent = Math.floor(audio.currentTime / 60) + ':' + String(Math.floor(audio.currentTime % 60)).padStart(2, '0');
            }
        });

        barProgress.addEventListener('input', () => {
            if (audio.duration) audio.currentTime = (barProgress.value / 100) * audio.duration;
        });

        audio.addEventListener('ended', () => {
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            barProgress.value = 0;
        });

        // Search
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.toLowerCase();
            cards.forEach(c => {
                const match = c.dataset.title.includes(q) || c.dataset.artist.includes(q);
                c.style.display = match ? '' : 'none';
            });
        });

        function openUpload() { document.getElementById('upload-modal').classList.remove('hidden'); document.getElementById('upload-modal').classList.add('flex'); }
        function closeUpload() { document.getElementById('upload-modal').classList.add('hidden'); document.getElementById('upload-modal').classList.remove('flex'); }

        document.body.style.paddingBottom = '80px';
    </script>

    @include('partials.player')
</body>
</html>
