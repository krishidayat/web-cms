<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutorial - {{ $station?->name ?? 'KBRBaik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>function toggleMobileMenu(){document.getElementById('mobile-menu').classList.toggle('hidden')}</script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">
    {{-- NAV --}}
    <nav class="bg-sky-800 text-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/kbrbaik-logo.png') }}" alt="KBRBaik" class="h-9 w-auto">
                <span class="text-lg font-bold tracking-tight">Radio KbrBaik</span>
            </a>
            <button onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-lg hover:bg-sky-700 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="hidden md:flex space-x-6 text-sm">
                <a href="{{ route('home') }}" class="hover:text-sky-200 transition">Beranda</a>
                <a href="{{ route('studio') }}" class="hover:text-sky-200 transition">Studio</a>
                <a href="{{ route('komunitas') }}" class="hover:text-sky-200 transition">Komunitas</a>
                <a href="{{ route('pelatihan') }}" class="hover:text-sky-200 transition">Pelatihan</a>
                <a href="{{ route('media') }}" class="hover:text-sky-200 transition">Media</a>
                <a href="{{ route('kredensi') }}" class="hover:text-sky-200 transition flex items-center gap-1">@auth<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>@endauth @guest<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>@endguest</a>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2 px-4">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Beranda</a>
            <a href="{{ route('studio') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Studio</a>
            <a href="{{ route('komunitas') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Komunitas</a>
            <a href="{{ route('pelatihan') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Pelatihan</a>
            <a href="{{ route('media') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Media</a>
        </div>
    </nav>

    {{-- HERO --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-sky-400 via-sky-500 to-sky-700 text-white">
        <div class="relative max-w-6xl mx-auto px-4 py-16 md:py-20 text-center">
            <h1 class="text-3xl md:text-5xl font-bold">Panduan & Tutorial</h1>
            <p class="text-white/80 mt-3 max-w-2xl mx-auto">Pelajari cara bergabung, menggunakan studio, produksi podcast, dan mengelola siaran radio streaming.</p>
        </div>
    </div>

    {{-- DAFTAR TUTORIAL --}}
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Tutorial 1: Cara Bergabung --}}
            <div class="bg-white rounded-xl border border-sky-200 overflow-hidden shadow-sm hover:shadow-md transition group">
                <div class="h-2 bg-sky-600"></div>
                <div class="p-5">
                    <span class="text-xs font-mono font-bold text-sky-500 uppercase tracking-widest">Panduan</span>
                    <h3 class="font-bold text-gray-900 mt-1">Cara Bergabung</h3>
                    <p class="text-sm text-gray-500 mt-2">Langkah-langkah mendaftar dan bergabung dengan komunitas Kabar Baik.</p>
                    <a href="#" class="inline-block mt-4 text-sm font-semibold text-sky-600 hover:text-sky-800">Baca Panduan →</a>
                </div>
            </div>

            {{-- Tutorial 2: Studio Kabar Baik --}}
            <div class="bg-white rounded-xl border border-green-200 overflow-hidden shadow-sm hover:shadow-md transition group">
                <div class="h-2 bg-green-600"></div>
                <div class="p-5">
                    <span class="text-xs font-mono font-bold text-green-500 uppercase tracking-widest">Panduan</span>
                    <h3 class="font-bold text-gray-900 mt-1">Studio Kabar Baik</h3>
                    <p class="text-sm text-gray-500 mt-2">Panduan menggunakan studio untuk produksi konten dan siaran.</p>
                    <a href="#" class="inline-block mt-4 text-sm font-semibold text-green-600 hover:text-green-800">Baca Panduan →</a>
                </div>
            </div>

            {{-- Tutorial 3: Podcast Audio/Video --}}
            <div class="bg-white rounded-xl border border-amber-200 overflow-hidden shadow-sm hover:shadow-md transition group">
                <div class="h-2 bg-amber-600"></div>
                <div class="p-5">
                    <span class="text-xs font-mono font-bold text-amber-500 uppercase tracking-widest">Panduan</span>
                    <h3 class="font-bold text-gray-900 mt-1">Podcast Audio/Video</h3>
                    <p class="text-sm text-gray-500 mt-2">Cara membuat, merekam, mengedit, dan mendistribusikan podcast.</p>
                    <a href="#" class="inline-block mt-4 text-sm font-semibold text-amber-600 hover:text-amber-800">Baca Panduan →</a>
                </div>
            </div>

            {{-- Tutorial 4: Teknis Siaran --}}
            <div class="bg-white rounded-xl border border-purple-200 overflow-hidden shadow-sm hover:shadow-md transition group">
                <div class="h-2 bg-purple-600"></div>
                <div class="p-5">
                    <span class="text-xs font-mono font-bold text-purple-500 uppercase tracking-widest">Panduan</span>
                    <h3 class="font-bold text-gray-900 mt-1">Teknis Siaran</h3>
                    <p class="text-sm text-gray-500 mt-2">Panduan teknis menjalankan siaran langsung dan jadwal siaran.</p>
                    <a href="#" class="inline-block mt-4 text-sm font-semibold text-purple-600 hover:text-purple-800">Baca Panduan →</a>
                </div>
            </div>

            {{-- Tutorial 5: Pengelolaan Radio Streaming --}}
            <div class="bg-white rounded-xl border border-red-200 overflow-hidden shadow-sm hover:shadow-md transition group">
                <div class="h-2 bg-red-600"></div>
                <div class="p-5">
                    <span class="text-xs font-mono font-bold text-red-500 uppercase tracking-widest">Panduan</span>
                    <h3 class="font-bold text-gray-900 mt-1">Pengelolaan Radio Streaming</h3>
                    <p class="text-sm text-gray-500 mt-2">Manajemen server radio, playlist, dan pengaturan siaran streaming.</p>
                    <a href="#" class="inline-block mt-4 text-sm font-semibold text-red-600 hover:text-red-800">Baca Panduan →</a>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="bg-sky-800 text-sky-200 py-6">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm">
            &copy; {{ date('Y') }} {{ $station?->name ?? 'KBRBaik' }}
        </div>
    </footer>

    @include('partials.player')
</body>
</html>
