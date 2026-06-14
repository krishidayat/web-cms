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
                    <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-white/20 border border-white/30">GKJ & GKI Jawa Tengah · Komunitas Digital</span>
                    <h1 class="text-4xl md:text-5xl font-bold mt-6 leading-tight">
                        Media yang <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-sky-200">menghidupkan</span><br>kabar baik
                    </h1>
                    <p class="text-white/80 mt-4 max-w-lg leading-relaxed">Platform podcast, radio streaming, dan literasi digital untuk membangun konektivitas jemaat lintas generasi — diperkuat AI, digerakkan komunitas.</p>
                    <div class="flex flex-wrap gap-3 mt-8">
                        <a href="#bergabung" class="bg-white text-sky-700 px-6 py-3 rounded-lg font-bold hover:bg-sky-50 transition inline-flex items-center gap-2">Bergabung sekarang <span>→</span></a>
                        <a href="{{ route('media') }}" class="border border-white/40 text-white px-6 py-3 rounded-lg font-semibold hover:bg-white/10 transition inline-flex items-center gap-2"><span>▶</span> Dengarkan siaran</a>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full max-w-md">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-6">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse"></span>
                            <span class="text-xs font-bold tracking-widest">SIARAN LIVE</span>
                        </div>
                        <h3 class="text-lg font-bold">Renungan Pagi Bersama</h3>
                        <p class="text-sm text-white/60">Pdt. Elia Suryo · GKJ Purwokerto</p>
                        <div class="flex items-center gap-1 mt-4 mb-4 h-8">
                            <div class="w-1 bg-white/30 rounded-full h-3"></div><div class="w-1 bg-white/50 rounded-full h-5"></div><div class="w-1 bg-white/30 rounded-full h-2"></div><div class="w-1 bg-white/70 rounded-full h-6"></div><div class="w-1 bg-white/30 rounded-full h-4"></div>
                            <div class="w-1 bg-white/50 rounded-full h-3"></div><div class="w-1 bg-white/30 rounded-full h-5"></div><div class="w-1 bg-white/70 rounded-full h-2"></div><div class="w-1 bg-white/30 rounded-full h-6"></div><div class="w-1 bg-white/50 rounded-full h-4"></div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button class="w-10 h-10 rounded-full bg-white text-sky-700 flex items-center justify-center font-bold hover:bg-sky-100 transition">▶</button>
                            <div class="flex-1">
                                <div class="h-1 bg-white/20 rounded-full"><div class="w-2/5 h-1 bg-white rounded-full"></div></div>
                                <div class="flex justify-between text-xs text-white/60 mt-1"><span>18:24</span><span>48:00</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-center gap-8 mt-6">
                        <div class="text-center"><div class="text-2xl font-bold">47+</div><div class="text-xs text-white/60">Gereja aktif</div></div>
                        <div class="text-center"><div class="text-2xl font-bold">320+</div><div class="text-xs text-white/60">Episode podcast</div></div>
                        <div class="text-center"><div class="text-2xl font-bold">12K</div><div class="text-xs text-white/60">Jemaat terhubung</div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 AKTIVITAS --}}
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-4">
                <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-sky-100 border border-sky-200 text-sky-600">program unggulan</span>
                <h2 class="text-3xl font-bold text-sky-900 mt-3">Empat Aktivitas KbrBaik</h2>
                <p class="text-gray-500 mt-2 max-w-2xl mx-auto">Bukan sekadar pendengar — jadilah bagian dari komunitas yang menciptakan, berbagi, dan menghidupkan kabar baik.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
                <div class="bg-sky-50 border border-sky-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-400 to-sky-500 text-white flex items-center justify-center text-xl mb-4">✦</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-sky-500">AKTIVITAS 01</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Kabar Media & AI</h3>
                    <p class="text-sm text-gray-500 mt-2">Gunakan AI generatif untuk membuat konten iman yang relevan — renungan, artikel, caption.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded">AI generatif</span><span class="text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded">multi-platform</span></div>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-500 text-white flex items-center justify-center text-xl mb-4">⟳</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-emerald-500">AKTIVITAS 02</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Kabar Intergenerasi</h3>
                    <p class="text-sm text-gray-500 mt-2">Ruang kolaborasi nyata antara generasi — hikmat senior bertemu kreativitas pemuda.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded">mentoring</span><span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded">lintas usia</span></div>
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-400 to-amber-500 text-white flex items-center justify-center text-xl mb-4">◉</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-amber-500">AKTIVITAS 03</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Kabar Digital Ministri</h3>
                    <p class="text-sm text-gray-500 mt-2">Wadah kreatif pemuda untuk memproduksi podcast, diskusi iman, dan konten kekinian.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded">podcast</span><span class="text-xs bg-amber-100 text-amber-700 px-2 py-1 rounded">radio streaming</span></div>
                </div>
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-6 hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-500 text-white flex items-center justify-center text-xl mb-4">◈</div>
                    <span class="text-xs font-mono font-bold tracking-widest text-purple-500">AKTIVITAS 04</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">Kabar Kolaborasi</h3>
                    <p class="text-sm text-gray-500 mt-2">Jejaring ekumenis antar gereja dan mitra strategis — berbagi sumber daya dan program bersama.</p>
                    <div class="flex flex-wrap gap-2 mt-4"><span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">ekumenis</span><span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">sinode</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA BERGABUNG (3 Tahap) --}}
    <section id="bergabung" class="py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-4">
                <span class="text-xs font-mono font-bold tracking-widest uppercase px-3 py-1 rounded-full bg-sky-100 border border-sky-200 text-sky-600">cara bergabung</span>
                <h2 class="text-3xl font-bold text-sky-900 mt-3">Dari kenalan, hingga bergerak bersama</h2>
                <p class="text-gray-500 mt-2 max-w-xl mx-auto">Tiga tahap sederhana — siapa pun bisa mulai, tanpa perlu keahlian teknis dulu.</p>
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

    {{-- KABAR BAIK UNTUK SEMUA --}}
    <section id="blog" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-sky-900">Kabar Baik Untuk Semua</h2>
                <a href="{{ route('kbrbaik.blog') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-600 hover:text-sky-800 transition">
                    Lihat Semua
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                </a>
            </div>
            <div class="flex flex-wrap gap-2 mb-8 border-b border-sky-200 pb-2" id="blog-tabs"></div>
            <div id="posts-loading" class="text-center py-12 hidden">
                <svg class="animate-spin h-8 w-8 text-sky-400 mx-auto" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="posts-grid"></div>
            <div id="posts-empty" class="text-center py-12 text-sky-400 hidden">Belum ada postingan.</div>
        </div>
    </section>
    <script>
    var currentCategory = 'kabar';
    function switchTab(slug) {
        currentCategory = slug;
        document.querySelectorAll('#blog .tab-btn').forEach(function(btn) {
            var isActive = btn.dataset.category === slug;
            btn.classList.toggle('bg-sky-800', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('bg-sky-50', !isActive);
            btn.classList.toggle('text-sky-600', !isActive);
        });
        fetchPosts(slug);
    }
    function renderPost(post) {
        var img = post.featured_image
            ? '<img src="' + post.featured_image + '" alt="' + post.title + '" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">'
            : '<div class="w-full h-full bg-gradient-to-br from-sky-200 to-sky-300"></div>';
        return '<a href="/posts/' + post.slug + '" class="group relative block rounded-xl overflow-hidden shadow-sm border border-sky-100 hover:shadow-lg transition-all duration-300">'
            + '<div class="aspect-[4/3] overflow-hidden">' + img + '</div>'
            + '<div class="absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/70 to-transparent">'
            + '<h4 class="text-white font-semibold text-sm leading-tight">' + post.title + '</h4>'
            + '<span class="text-xs text-white/80">' + post.published_at + '</span></div></a>';
    }
    async function fetchPosts(slug) {
        var grid = document.getElementById('posts-grid');
        var loading = document.getElementById('posts-loading');
        var empty = document.getElementById('posts-empty');
        grid.classList.add('hidden');
        empty.classList.add('hidden');
        loading.classList.remove('hidden');
        try {
            var url = '/api/posts/group/kbrbaik/' + slug;
            var res = await fetch(url);
            var json = await res.json();
            var posts = json.data || [];
            loading.classList.add('hidden');
            if (posts.length === 0) {
                empty.classList.remove('hidden');
                grid.classList.add('hidden');
            } else {
                grid.innerHTML = posts.map(renderPost).join('');
                grid.classList.remove('hidden');
            }
        } catch(e) {
            loading.classList.add('hidden');
            empty.classList.remove('hidden');
            empty.textContent = 'Gagal memuat postingan.';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        var container = document.getElementById('blog-tabs');
        if (!container) return;
        fetch('/api/kbrbaik/categories').then(function(r) { return r.json(); }).then(function(cats) {
            cats.forEach(function(c, i) {
                var btn = document.createElement('button');
                btn.className = 'tab-btn px-5 py-2 rounded-t-lg text-sm font-semibold transition-all duration-200';
                if (i === 0) { btn.classList.add('bg-sky-800', 'text-white'); }
                else { btn.classList.add('bg-sky-50', 'text-sky-600'); }
                btn.dataset.category = c.slug;
                btn.textContent = c.name;
                btn.onclick = function() { switchTab(c.slug); };
                container.appendChild(btn);
            });
        }).catch(function() {});
        fetchPosts('kabar');
    });
    </script>
    {{-- FOOTER --}}
    {{-- KABAR BAIK UNTUK SEMUA --}}
    <section id="blog" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-sky-900">Kabar Baik Untuk Semua</h2>
                <a href="{{ route('kbrbaik.blog') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-600 hover:text-sky-800 transition">
                    Lihat Semua
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                </a>
            </div>
            <div class="flex flex-wrap gap-2 mb-8 border-b border-sky-200 pb-2" id="blog-tabs"></div>
            <div id="posts-loading" class="text-center py-12 hidden">
                <svg class="animate-spin h-8 w-8 text-sky-400 mx-auto" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="posts-grid"></div>
            <div id="posts-empty" class="text-center py-12 text-sky-400 hidden">Belum ada postingan.</div>
        </div>
    </section>
    <script>
    var currentCategory = 'kabar';
    function switchTab(slug) {
        currentCategory = slug;
        document.querySelectorAll('#blog .tab-btn').forEach(function(btn) {
            var isActive = btn.dataset.category === slug;
            btn.classList.toggle('bg-sky-800', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('bg-sky-50', !isActive);
            btn.classList.toggle('text-sky-600', !isActive);
        });
        fetchPosts(slug);
    }
    function renderPost(post) {
        var img = post.featured_image
            ? '<img src="' + post.featured_image + '" alt="' + post.title + '" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">'
            : '<div class="w-full h-full bg-gradient-to-br from-sky-200 to-sky-300"></div>';
        return '<a href="/posts/' + post.slug + '" class="group relative block rounded-xl overflow-hidden shadow-sm border border-sky-100 hover:shadow-lg transition-all duration-300">'
            + '<div class="aspect-[4/3] overflow-hidden">' + img + '</div>'
            + '<div class="absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/70 to-transparent">'
            + '<h4 class="text-white font-semibold text-sm leading-tight">' + post.title + '</h4>'
            + '<span class="text-xs text-white/80">' + post.published_at + '</span></div></a>';
    }
    async function fetchPosts(slug) {
        var grid = document.getElementById('posts-grid');
        var loading = document.getElementById('posts-loading');
        var empty = document.getElementById('posts-empty');
        grid.classList.add('hidden');
        empty.classList.add('hidden');
        loading.classList.remove('hidden');
        try {
            var url = '/api/posts/group/kbrbaik/' + slug;
            var res = await fetch(url);
            var json = await res.json();
            var posts = json.data || [];
            loading.classList.add('hidden');
            if (posts.length === 0) {
                empty.classList.remove('hidden');
                grid.classList.add('hidden');
            } else {
                grid.innerHTML = posts.map(renderPost).join('');
                grid.classList.remove('hidden');
            }
        } catch(e) {
            loading.classList.add('hidden');
            empty.classList.remove('hidden');
            empty.textContent = 'Gagal memuat postingan.';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        var container = document.getElementById('blog-tabs');
        if (!container) return;
        fetch('/api/kbrbaik/categories').then(function(r) { return r.json(); }).then(function(cats) {
            cats.forEach(function(c, i) {
                var btn = document.createElement('button');
                btn.className = 'tab-btn px-5 py-2 rounded-t-lg text-sm font-semibold transition-all duration-200';
                if (i === 0) { btn.classList.add('bg-sky-800', 'text-white'); }
                else { btn.classList.add('bg-sky-50', 'text-sky-600'); }
                btn.dataset.category = c.slug;
                btn.textContent = c.name;
                btn.onclick = function() { switchTab(c.slug); };
                container.appendChild(btn);
            });
        }).catch(function() {});
        fetchPosts('kabar');
    });
    </script>
    <footer class="bg-sky-800 text-sky-200 py-8">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm">&copy; {{ date('Y') }} Radio KbrBaik. All rights reserved.</div>
    </footer>

    @include('partials.player')
</body>
</html>
