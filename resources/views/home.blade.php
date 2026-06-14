<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KBRBaik - Radio Komunitas & AI Otonom</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>function toggleMobileMenu(){document.getElementById('mobile-menu').classList.toggle('hidden')}</script>
</head>
<body class="bg-sky-50 text-gray-900 min-h-screen">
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

    {{-- HERO: Media yang menghidupkan kabar baik --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-sky-400 via-sky-500 to-sky-700 text-white">
        <div class="max-w-6xl mx-auto px-4 py-16 md:py-20">
            <div class="flex flex-col lg:flex-row items-center gap-10">
                <div class="lg:w-1/2">
                    <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-white/20 border border-white/30">Komunitas Digital yang berdampak</span>
                    <h1 class="text-4xl md:text-5xl font-bold mt-6 leading-tight">
                        Media yang <br><span id="ketik" class="text-transparent bg-clip-text bg-gradient-to-r from-white to-sky-200 font-bold"></span><br>kabar baik
                    </h1>
                    <p class="text-white/80 mt-4 max-w-lg leading-relaxed">Platform podcast, radio streaming, dan literasi digital untuk membangun konektivitas jemaat lintas generasi — diperkuat AI, digerakkan komunitas.</p>
                        <a href="#bergabung" class="bg-white text-sky-700 px-6 py-3 rounded-lg font-bold hover:bg-sky-50 transition inline-flex items-center gap-2">Bergabung sekarang <span>→</span></a>
                        <a href="{{ route('media') }}" class="border border-white/40 text-white px-6 py-3 rounded-lg font-semibold hover:bg-white/10 transition inline-flex items-center gap-2"><span>▶</span> Dengarkan siaran</a>
                </div>
                <div class="lg:w-1/2 w-full max-w-md">
                    <div class="bg-black/30 border border-white/20 rounded-2xl overflow-hidden shadow-xl">
                        <div class="aspect-video bg-gradient-to-br from-gray-900 to-gray-800 flex items-center justify-center relative group cursor-pointer">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur border border-white/30 flex items-center justify-center group-hover:bg-white/30 transition hover:scale-110">
                                    <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                            <div class="absolute bottom-3 left-3 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                                <span class="text-xs font-bold text-white/90">SIARAN</span>
                            </div>
                            <div class="absolute bottom-3 right-3">
                                <span class="text-xs text-white/60 bg-black/50 px-2 py-0.5 rounded">Siaran Langsung</span>
                            </div>
                            <svg class="absolute top-3 right-3 w-5 h-5 text-white/30" viewBox="0 0 24 24" fill="currentColor"><path d="M21.543 6.498C22 8.28 22 12 22 12s0 3.72-.457 5.502c-.254.985-.997 1.76-1.938 2.022C17.896 20 12 20 12 20s-5.893 0-7.605-.476c-.945-.266-1.687-1.04-1.938-2.022C2 15.72 2 12 2 12s0-3.72.457-5.502c.254-.985.997-1.76 1.938-2.022C6.107 4 12 4 12 4s5.896 0 7.605.476c.945.266 1.687 1.04 1.938 2.022zM10 15.5l6-3.5-6-3.5v7z"/></svg>
                        </div>
                        <div class="p-4 bg-white/5 backdrop-blur-sm">
                            <p class="text-sm text-white/80">Tonton siaran langsung dari studio KbrBaik.</p>
                            <a href="{{ route('komunitas') }}" class="inline-block mt-2 text-xs text-sky-300 hover:text-white transition">Kunjungi Komunitas Studio →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 AKTIVITAS --}}
    <section class="py-16 bg-gradient-to-b from-white to-sky-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1 text-center">
                    <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-sky-100 border border-sky-200 text-sky-600">Wiki Kabar Baik</span>
                    <h2 class="text-3xl font-bold text-sky-900 mt-3">Aktivitas Kabar Baik</h2>
                    <p class="text-gray-500 mt-2 max-w-2xl mx-auto">Bukan sekadar pendengar — jadilah bagian dari komunitas yang menciptakan, berbagi, dan menghidupkan kabar baik.</p>
                </div>
                <a href="{{ route('services') }}" class="shrink-0 text-sky-400 hover:text-sky-600 transition mt-2" title="Buka Wiki">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                </a>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
                <div class="bg-sky-50 border border-sky-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-400 to-sky-500 text-white flex items-center justify-center text-xl mb-4">✦</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-sky-500">AKTIVITAS 01</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Literasi Digital</h3>
                    <p class="text-sm text-gray-500 mt-2">Gunakan AI generatif untuk membuat konten iman yang relevan — renungan, artikel, caption.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded">AI generatif</span><span class="text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded">multi-platform</span></div>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-500 text-white flex items-center justify-center text-xl mb-4">⟳</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-emerald-500">AKTIVITAS 02</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Intergenerasi</h3>
                    <p class="text-sm text-gray-500 mt-2">Ruang kolaborasi nyata antara generasi — hikmat senior bertemu kreativitas pemuda.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded">mentoring</span><span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded">lintas usia</span></div>
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-500 text-white flex items-center justify-center text-xl mb-4">◉</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-amber-500">AKTIVITAS 03</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Digital Ministri</h3>
                    <p class="text-sm text-gray-500 mt-2">Wadah kreatif pemuda untuk memproduksi podcast, diskusi iman, dan konten kekinian.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded">podcast</span><span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded">radio streaming</span></div>
                </div>
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-500 text-white flex items-center justify-center text-xl mb-4">◈</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-purple-500">AKTIVITAS 04</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Kolaborasi</h3>
                    <p class="text-sm text-gray-500 mt-2">Jejaring ekumenis antar gereja dan mitra strategis — berbagi sumber daya dan program bersama.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">ekumenis</span><span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">sinode</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA BERGABUNG (3 Tahap) --}}
    
{{-- NARASI KABAR BAIK --}}
<section class="py-16 bg-gradient-to-b from-sky-50 to-white border-t border-sky-100">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1 text-center">
                <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-sky-100 border border-sky-200 text-sky-600">Inspirasi dan Narasi Kabar Baik</span>
                <h2 class="text-3xl font-bold text-sky-900 mt-3">Mata dan Telinga bagi Kabar Baik</h2>
                <p class="text-gray-500 mt-2 max-w-2xl mx-auto">Bukan sekadar pendengar — jadilah bagian dari komunitas yang menciptakan, berbagi, dan menghidupkan kabar baik.</p>
            </div>
                <a href="{{ route('kbrbaik.blog') }}" class="shrink-0 text-sky-400 hover:text-sky-600 transition mt-2" title="Buka blog">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                </a>
            </div>
        @if(isset($latestPosts) && $latestPosts->count())
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestPosts as $post)
            <a href="{{ route('post', $post->slug) }}" class="bg-white border border-sky-200 rounded-xl overflow-hidden hover:shadow-lg transition group">
                @if($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-40 object-cover group-hover:scale-105 transition duration-300">
                @else
                <div class="w-full h-40 bg-gradient-to-br from-sky-200 to-sky-300 flex items-center justify-center">
                    <svg class="w-12 h-12 text-sky-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/></svg>
                </div>
                @endif
                <div class="p-4">
                    @if($post->category)
                    <span class="text-xs font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded">{{ $post->category->name }}</span>
                    @endif
                    <h3 class="font-semibold text-gray-900 mt-2 group-hover:text-sky-700 transition">{{ $post->title }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ Str::limit($post->lead ?? $post->excerpt ?? strip_tags($post->body), 80) }}</p>
                    <span class="text-xs font-semibold text-sky-600 mt-3 inline-block group-hover:underline">Baca &rarr;</span>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-400">
            <p>Belum ada narasi.</p>
        </div>
        @endif
    </div>
</section>

<section id="bergabung" class="py-16 bg-gradient-to-b from-white to-sky-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1 text-center">
                    <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-sky-100 border border-sky-200 text-sky-600">cara bergabung</span>
                    <h2 class="text-3xl font-bold text-sky-900 mt-3">Dari kenalan, hingga bergerak bersama</h2>
                    <p class="text-gray-500 mt-2 max-w-xl mx-auto">Tiga tahap sederhana — siapa pun bisa mulai, tanpa perlu keahlian teknis dulu.</p>
                </div>
                <a href="{{ route('tutorial') }}" class="shrink-0 text-sky-400 hover:text-sky-600 transition mt-2" title="Buka tutorial">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                </a>
            </div>
            <div class="grid md:grid-cols-3 gap-6 mt-10">
                <div class="bg-white border border-sky-200 rounded-xl p-6 hover:shadow-lg transition relative">
                    <span class="absolute top-4 right-4 text-4xl font-bold text-sky-100">01</span>
                    <div class="w-14 h-14 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mb-4">📣</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-sky-500">TAHAP 1 · SOSIALISASI</span>
                    <h3 class="font-bold text-gray-900 mt-2">Kenali & temukan komunitasmu</h3>
                    <p class="text-sm text-gray-500 mt-2">Pintu masuk pertama — agar jemaat tahu ada komunitas digital yang bisa dimasuki.</p>
                    <ul class="mt-4 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-sky-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Siaran radio & podcast perkenalan</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-sky-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Media sosial aktif dengan cerita jemaat</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-sky-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Temu komunitas di gereja lokal</li>
                    </ul>
                </div>
                <div class="bg-white border border-emerald-200 rounded-xl p-6 hover:shadow-lg transition relative">
                    <span class="absolute top-4 right-4 text-4xl font-bold text-emerald-100">02</span>
                    <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mb-4">🎓</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-emerald-500">TAHAP 2 · PELATIHAN</span>
                    <h3 class="font-bold text-gray-900 mt-2">Diperlengkapi untuk berkarya</h3>
                    <p class="text-sm text-gray-500 mt-2">Bekal nyata sebelum bergerak — praktis, berbasis alat yang sudah dimiliki jemaat.</p>
                    <ul class="mt-4 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Workshop podcast — rekam & upload</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Literasi AI untuk konten iman</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Produksi konten hanya dari HP</li>
                    </ul>
                </div>
                <div class="bg-white border border-amber-200 rounded-xl p-6 hover:shadow-lg transition relative">
                    <span class="absolute top-4 right-4 text-4xl font-bold text-amber-100">03</span>
                    <div class="w-14 h-14 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mb-4">🔨</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-amber-500">TAHAP 3 · BELAJAR SAMBIL BERBUAT</span>
                    <h3 class="font-bold text-gray-900 mt-2">Langsung berkarya & bertumbuh</h3>
                    <p class="text-sm text-gray-500 mt-2">Laboratorium hidup — tiap produksi adalah pembelajaran dan pelayanan nyata.</p>
                    <ul class="mt-4 space-y-2 text-sm text-gray-600">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Produksi episode nyata bersama tim</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Refleksi & review mingguan</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Karya masuk platform resmi komunitas</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- PELAYANAN --}}
    <section class="py-16 bg-gradient-to-b from-sky-50 to-white border-t border-sky-100">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1 text-center">
                    <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-sky-100 border border-sky-200 text-sky-600">Pelayanan sebagai praktek spiritualitas</span>
                    <h2 class="text-3xl font-bold text-sky-900 mt-3">Memaknai Pelayanan KbrBaik.live</h2>
                    <p class="text-gray-500 mt-2 max-w-xl mx-auto">Memaknai persahabatan, menjadi perjalanan pelayanan bersama</p>
                </div>
            </div>
        </div>
    </section>

    {{-- PERJALANAN GAGASAN --}}
    <section class="py-16 bg-gradient-to-b from-white to-sky-50 border-t border-sky-200">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Card 1 --}}
                <div class="bg-gradient-to-br from-sky-50 to-white border border-sky-200 rounded-xl p-6 hover:shadow-lg transition relative">
                    <span class="absolute top-4 right-4 text-4xl font-bold text-sky-100">01</span>
                    <div class="w-14 h-14 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mb-4">📡</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-sky-500">BERSAHABAT DENGAN MEDIA</span>
                    <h3 class="font-bold text-gray-900 mt-2">Media sebagai ekspresi diri</h3>
                    <p class="text-sm text-gray-500 mt-2">Manusia adalah media dan pesan dalam komunikasi. Bersahabat dengan media menjadi sarana pengembangan diri untuk menjadi komunikator yang baik.</p>
                </div>

                {{-- Card 2 --}}
                <div class="bg-gradient-to-br from-emerald-50 to-white border border-emerald-200 rounded-xl p-6 hover:shadow-lg transition relative">
                    <span class="absolute top-4 right-4 text-4xl font-bold text-emerald-100">02</span>
                    <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mb-4">🌐</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-emerald-500">BERSAHABAT DI INTERGENERASI</span>
                    <h3 class="font-bold text-gray-900 mt-2">Berdamai dengan perubahan</h3>
                    <p class="text-sm text-gray-500 mt-2">Jaman berubah, persahabatan adalah sarana berdamai dengan perubahan — lintas generasi, lintas wilayah, dan selalu menemukan kesamaan diri dan kebijaksanaan ketika menjadi pribadi yang terbuka dan bermakna.</p>
                </div>

                {{-- Card 3 --}}
                <div class="bg-gradient-to-br from-amber-50 to-white border border-amber-200 rounded-xl p-6 hover:shadow-lg transition relative">
                    <span class="absolute top-4 right-4 text-4xl font-bold text-amber-100">03</span>
                    <div class="w-14 h-14 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mb-4">✍️</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-amber-500">BERSAHABAT DENGAN NARASI</span>
                    <h3 class="font-bold text-gray-900 mt-2">Dari gagasan menjadi kenyataan</h3>
                    <p class="text-sm text-gray-500 mt-2">Menuliskan narasi, mengucapkan kalimat persahabatan, dan menggandeng tangan dalam pekerjaan pelayanan — menjadikan ide menjadi kenyataan dari harapan baik bagi semua orang.</p>
                </div>

                {{-- Card 4 --}}
                <div class="bg-gradient-to-br from-purple-50 to-white border border-purple-200 rounded-xl p-6 hover:shadow-lg transition relative">
                    <span class="absolute top-4 right-4 text-4xl font-bold text-purple-100">04</span>
                    <div class="w-14 h-14 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-2xl mb-4">⏳</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-purple-500">WAKTU ADALAH KESEMPATAN</span>
                    <h3 class="font-bold text-gray-900 mt-2">Warisan baik bagi semua</h3>
                    <p class="text-sm text-gray-500 mt-2">Memeluk bagian penting dari warisan baik di masa lalu, mengolah dalam zaman kekinian, dan menjadi warisan baik dari sang Pencipta bagi semua.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-sky-800 text-sky-200 py-8">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm">&copy; {{ date('Y') }} Radio KbrBaik. All rights reserved.</div>
    </footer>

    @include('partials.player')
</body>
<script>
var words = ['MEMBERITAKAN','MENGHIDUPI','MERAYAKAN','DIGERAKKAN'];
var el = document.getElementById('ketik');
var i = 0, ci = 0, del = false;
function tik(){
  var w = words[i];
  el.textContent = del ? w.substring(0,ci-1) : w.substring(0,ci+1);
  del ? ci-- : ci++;
  if(!del && ci===w.length){ setTimeout(function(){del=true;setTimeout(tik,1200);}, 2500); return; }
  if(del && ci===0){ del=false; i=(i+1)%words.length; }
  setTimeout(tik, del ? 40 : 90);
}
tik();
</script>
</html>
