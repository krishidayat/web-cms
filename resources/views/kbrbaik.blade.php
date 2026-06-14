<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $station?->name ?? 'Radio Kabar Baik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }
    </script>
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
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="hidden md:flex space-x-6 text-sm">
                <a href="{{ route('home') }}" class="hover:text-sky-200 transition">Beranda</a>
                <a href="{{ route('agenda') }}" class="hover:text-sky-200 transition">Agenda</a>
                <a href="{{ route('komunitas') }}" class="hover:text-sky-200 transition">Komunitas</a>
                <a href="{{ route('services') }}" class="hover:text-sky-200 transition">Layanan</a>
                <a href="{{ route('pelatihan') }}" class="hover:text-sky-200 transition">Pelatihan</a>
                <a href="{{ route('galeri') }}" class="hover:text-sky-200 transition">Galeri</a>
                <a href="{{ route('media') }}" class="hover:text-sky-200 transition">Radio</a>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2 px-4">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Beranda</a>
            <a href="{{ route('agenda') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Agenda</a>
            <a href="{{ route('komunitas') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Komunitas</a>
            <a href="{{ route('services') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Layanan</a>
            <a href="{{ route('pelatihan') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Pelatihan</a>
            <a href="{{ route('galeri') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Galeri</a>
            <a href="{{ route('media') }}" class="block px-3 py-2 rounded-lg hover:bg-sky-700 transition text-sm">Radio</a>
        </div>
    </nav>

    {{-- HERO SLIDER --}}
    @php $heroPosts = $featuredPosts->isEmpty() && $projectPosts->isEmpty() ? null : $featuredPosts->merge($projectPosts) @endphp
    <section class="relative overflow-hidden bg-gradient-to-br from-sky-400 via-sky-500 to-sky-700 text-white" id="hero-slider">
        @if ($heroPosts && $heroPosts->count())
        <div class="relative h-[60vh] min-h-[400px]">
            @foreach ($heroPosts as $i => $post)
            <div class="absolute inset-0 transition-opacity duration-700 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}" data-slide="{{ $i }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent z-10"></div>
                @if ($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full bg-gradient-to-br from-sky-400 to-sky-600"></div>
                @endif
                <div class="absolute bottom-0 left-0 right-0 z-20 p-6 md:p-12 max-w-6xl mx-auto">
                    @if ($post->category)
                    <span class="text-xs font-semibold bg-white/20 text-white px-3 py-1 rounded-full backdrop-blur">{{ $post->category->name }}</span>
                    @endif
                    <h2 class="text-2xl md:text-4xl font-bold text-white mt-3 mb-2 max-w-2xl">{{ $post->title }}</h2>
                    @if ($post->excerpt)
                    <p class="text-sm md:text-base text-gray-200 max-w-xl">{{ Str::limit($post->excerpt, 150) }}</p>
                    @endif
                    <a href="{{ route('post', $post->slug) }}" class="inline-block mt-4 bg-white text-sky-700 px-5 py-2 rounded-lg font-semibold text-sm hover:bg-sky-50 transition">Baca Selengkapnya</a>
                </div>
            </div>
            @endforeach
        </div>
        {{-- Dots --}}
        <div class="absolute bottom-4 right-4 md:right-12 z-30 flex gap-2">
            @foreach ($heroPosts as $i => $post)
            <button class="w-2.5 h-2.5 rounded-full transition-all {{ $i === 0 ? 'bg-white w-6' : 'bg-white/50' }}" data-dot="{{ $i }}" onclick="goSlide({{ $i }})"></button>
            @endforeach
        </div>
        {{-- Arrows --}}
        <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white transition backdrop-blur">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 z-30 w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white transition backdrop-blur">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        @else
        <div class="max-w-6xl mx-auto px-4 py-20 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-4">{{ $station?->name ?? 'Radio Kabar Baik' }}</h1>
            <p class="text-xl text-sky-100 max-w-2xl mx-auto">{{ $station?->description }}</p>
            <div class="mt-8 flex justify-center gap-4">
                <a href="#projects" class="bg-white text-sky-700 px-6 py-3 rounded-lg font-semibold hover:bg-sky-50 transition">Lihat Layanan</a>
                <button onclick="document.getElementById('kbr-btn-play').click()" class="border border-white/30 px-6 py-3 rounded-lg font-semibold hover:bg-white/10 transition">Dengarkan Live</button>
            </div>
        </div>
        @endif
    </section>

    <script>
    var currentSlide = 0;
    var totalSlides = {{ $heroPosts && $heroPosts->count() ? $heroPosts->count() : 0 }};
    var autoSlide = totalSlides > 1 ? setInterval(nextSlide, 5000) : null;

    function showSlide(i) {
        if (totalSlides === 0) return;
        document.querySelectorAll('#hero-slider [data-slide]').forEach(function(el, idx) {
            el.classList.toggle('opacity-100', idx === i);
            el.classList.toggle('opacity-0', idx !== i);
        });
        document.querySelectorAll('#hero-slider [data-dot]').forEach(function(el, idx) {
            el.classList.toggle('bg-white', idx === i);
            el.classList.toggle('bg-white/50', idx !== i);
            el.classList.toggle('w-6', idx === i);
            el.classList.toggle('w-2.5', idx !== i);
        });
    }

    function goSlide(i) { clearInterval(autoSlide); currentSlide = i; showSlide(i); if (totalSlides > 1) autoSlide = setInterval(nextSlide, 5000); }
    function prevSlide() { goSlide(currentSlide === 0 ? totalSlides - 1 : currentSlide - 1); }
    function nextSlide() { goSlide((currentSlide + 1) % totalSlides); }
    </script>

    {{-- PROJECTS --}}
    <section id="projects" class="py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-3 text-sky-900">Aktivitas Kabar Baik</h2>
                <p class="text-sky-600">Inisiatif dan karya yang sedang dan telah kami kembangkan.</p>
            </div>

            @if ($projects->count())
            <div class="grid md:grid-cols-2 gap-6">
                @foreach ($projects as $project)
                <a href="{{ $project->url ?: '#' }}" target="{{ $project->url ? '_blank' : '_self' }}" rel="noopener"
                   class="group relative block rounded-xl overflow-hidden shadow-sm border border-sky-100 hover:shadow-lg transition-all duration-300">
                    <div class="aspect-[4/3] overflow-hidden">
                        @if ($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                        <div class="w-full h-full bg-gradient-to-br
                            @switch($project->category)
                                @case('media') from-sky-400 to-sky-600 @break
                                @case('ai') from-purple-400 to-purple-600 @break
                                @case('podcast') from-green-400 to-green-600 @break
                                @case('kolaborasi') from-orange-400 to-orange-600 @break
                                @default from-sky-300 to-sky-500
                            @endswitch">
                            <div class="w-full h-full flex items-center justify-center text-6xl opacity-80">
                                {{ $project->icon ?? '🚀' }}
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/70 to-transparent">
                        <span class="text-xs font-semibold text-white/90 bg-white/20 px-2.5 py-0.5 rounded-full backdrop-blur inline-block mb-1.5">
                            {{ ucfirst($project->category) }}
                        </span>
                        <h3 class="text-white font-bold text-lg leading-tight">{{ $project->title }}</h3>
                        <p class="text-white/80 text-sm mt-1 line-clamp-2">{{ $project->description }}</p>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <div class="text-center py-16 text-sky-400">
                <p class="text-lg">Belum ada project</p>
            </div>
            @endif
        </div>
    </section>

    {{-- BLOG SECTION --}}
    <section id="blog" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-sky-900">Kabar Baik Untuk Semua</h2>
                <a href="{{ route('kbrbaik.blog') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-800 transition">Lihat Semua &rarr;</a>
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
    <footer class="bg-sky-800 text-sky-200 py-8">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm">
            <p>&copy; {{ date('Y') }} {{ $station?->name ?? 'Radio Kabar Baik' }}. All rights reserved.</p>
        </div>
    </footer>
@include('partials.player')
</body>
</html>
