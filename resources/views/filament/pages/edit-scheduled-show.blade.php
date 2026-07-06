<x-filament-panels::page>
<div>
<style>
  :root{--brand-darkest:#121214;--brand-dark:#1a1a1e;--brand-panel:#222227;--brand-border:#2e2e35;--brand-orange:#f05a28}
  ::-webkit-scrollbar{width:5px;height:5px}
  ::-webkit-scrollbar-track{background:#1a1a1e}
  ::-webkit-scrollbar-thumb{background:#3e3e4a;border-radius:3px}
  ::-webkit-scrollbar-thumb:hover{background:#f05a28}
  @keyframes pulse-red{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.7;transform:scale(.95)}}
  .animate-pulse-red{animation:pulse-red 2s infinite}
  @keyframes slide-up{0%{transform:translateY(8px);opacity:0}100%{transform:translateY(0);opacity:1}}
  .animate-slide-up{animation:slide-up .25s ease-out}
  .library-item:hover{background:rgba(240,90,40,0.08);border-color:var(--brand-orange)!important}
  .entry-row:hover{background:rgba(240,90,40,0.04)}
  .entry-row.dragging{opacity:.5}
  .drop-zone{border:2px dashed transparent;transition:border-color .2s}
  .drop-zone.drag-over{border-color:var(--brand-orange);background:rgba(240,90,40,0.05)}
  .sidebar-toggle{background:var(--brand-panel);border:1px solid var(--brand-border);cursor:pointer;color:#6b7280}
  .sidebar-toggle:hover{color:#e5e7eb}
  .onair-btn{transition:all .2s;font-weight:700}
  .progress-bar{height:4px;border-radius:2px;overflow:hidden;background:var(--brand-darkest)}
  .progress-bar-fill{height:100%;border-radius:2px;transition:width 1s linear}
</style>

<div class="space-y-4" x-data="editor()">
  {{-- Broadcast Header --}}
  <div class="flex items-center gap-4 p-3 rounded-xl shadow-sm border" style="background:var(--brand-dark);border-color:var(--brand-border)">
    {{-- Logo --}}
    <div class="shrink-0 w-10 h-10 rounded-lg overflow-hidden flex items-center justify-center" style="background:var(--brand-panel)">
      @php $logo = $this->schedule->station?->logo ?? ($this->schedule->show?->station?->logo ?? null); @endphp
      @if($logo)
        <img src="{{ asset('storage/'.$logo) }}" alt="" class="w-full h-full object-contain">
      @else
        <span class="text-lg font-bold" style="color:var(--brand-orange)">R</span>
      @endif
    </div>

    {{-- Meta image (album art placeholder) --}}
    <div class="shrink-0 w-10 h-10 rounded-lg overflow-hidden" style="background:var(--brand-panel)">
      <div class="w-full h-full flex items-center justify-center text-lg" style="color:#3e3e4a">🎵</div>
    </div>

    {{-- Track info + progress --}}
    <div class="min-w-0 flex-1">
      <div class="text-[11px] font-semibold truncate" style="color:#e5e7eb">Now Playing</div>
      <div class="text-[13px] font-bold truncate" style="color:#fff">{{ $this->schedule->show?->name ?? $this->schedule->name }}</div>
      <div class="progress-bar mt-1">
        <div class="progress-bar-fill" style="width:45%;background:var(--brand-orange)"></div>
      </div>
    </div>

    {{-- Show name + progress --}}
    <div class="min-w-0 flex-1 hidden sm:block">
      <div class="text-[11px] font-semibold truncate" style="color:#e5e7eb">{{ $this->schedule->show?->name ?? $this->schedule->name }}</div>
      <div class="text-[10px]" style="color:#6b7280">{{ $this->schedule->start_time->format('H:i') }} — {{ $this->schedule->end_time->format('H:i') }}</div>
      <div class="progress-bar mt-1">
        <div class="progress-bar-fill" style="width:{{ $this->getDurationPercent() }}%;{{ $this->getRemainingSeconds() < 0 ? 'background:#ef4444' : 'background:#22c55e' }}"></div>
      </div>
    </div>

    {{-- ONAIR button --}}
    <button class="onair-btn shrink-0 rounded-lg px-4 py-2 text-xs flex items-center gap-1.5"
            style="background:#dc2626;color:#fff"
            x-on:click="onair = !onair"
            x-init="onair = true">
      <span class="w-2 h-2 rounded-full" :style="onair ? 'background:#fff;animation:pulse-red 2s infinite' : 'background:#6b7280'"></span>
      <span x-text="onair ? 'ON AIR' : 'OFF AIR'"></span>
    </button>
  </div>

  {{-- Split Panel --}}
  <div class="flex gap-4">
    {{-- LEFT: Media Library (collapsible) --}}
    <div class="rounded-xl shadow-sm border flex flex-col transition-all duration-300"
         style="background:var(--brand-panel);border-color:var(--brand-border);max-height:calc(100vh - 260px)"
         :style="sidebarOpen ? 'width:35%' : 'width:48px'">
      {{-- Tabs --}}
      <div class="flex border-b shrink-0" style="border-color:var(--brand-border)"
           :class="sidebarOpen ? 'flex-row' : 'flex-col'">
        <button wire:click="$set('libraryTab', 'tracks')"
                class="text-[10px] font-semibold uppercase tracking-wider py-2.5 transition"
                :class="sidebarOpen ? 'flex-1' : 'px-3'"
                style="{{ $this->libraryTab === 'tracks' ? 'color:var(--brand-orange);border-bottom:2px solid var(--brand-orange)' : 'color:#6b7280;border-bottom:2px solid transparent' }}"
                x-show="sidebarOpen">🎵 <span x-show="sidebarOpen">Tracks</span></button>
        <button wire:click="$set('libraryTab', 'tracks')"
                class="text-[10px] font-semibold uppercase tracking-wider py-2.5 transition"
                :class="sidebarOpen ? 'flex-1' : 'px-3'"
                style="{{ $this->libraryTab === 'tracks' ? 'color:var(--brand-orange);border-bottom:2px solid var(--brand-orange)' : 'color:#6b7280;border-bottom:2px solid transparent' }}"
                x-show="!sidebarOpen">🎵</button>
        <button wire:click="$set('libraryTab', 'playlists')"
                class="text-[10px] font-semibold uppercase tracking-wider py-2.5 transition"
                :class="sidebarOpen ? 'flex-1' : 'px-3'"
                style="{{ $this->libraryTab === 'playlists' ? 'color:var(--brand-orange);border-bottom:2px solid var(--brand-orange)' : 'color:#6b7280;border-bottom:2px solid transparent' }}"
                x-show="sidebarOpen">📋 <span x-show="sidebarOpen">Playlists</span></button>
        <button wire:click="$set('libraryTab', 'playlists')"
                class="text-[10px] font-semibold uppercase tracking-wider py-2.5 transition"
                :class="sidebarOpen ? 'flex-1' : 'px-3'"
                style="{{ $this->libraryTab === 'playlists' ? 'color:var(--brand-orange);border-bottom:2px solid var(--brand-orange)' : 'color:#6b7280;border-bottom:2px solid transparent' }}"
                x-show="!sidebarOpen">📋</button>
      </div>

      {{-- Search --}}
      <div class="p-2 border-b shrink-0" style="border-color:var(--brand-border)" x-show="sidebarOpen">
        <input wire:model.live.debounce.300ms="search" placeholder="Cari trek..."
               class="w-full text-xs rounded px-2.5 py-1.5 border outline-none"
               style="background:var(--brand-darkest);border-color:var(--brand-border);color:#e5e7eb">
      </div>

      {{-- Content --}}
      <div class="flex-1 overflow-y-auto p-2 space-y-1" x-show="sidebarOpen">
        @if($this->libraryTab === 'playlists')
          @foreach($this->getPlaylists() as $playlist)
            <div class="library-item border rounded p-2.5 cursor-pointer transition"
                 style="border-color:var(--brand-border);background:var(--brand-darkest)"
                 x-on:click="$wire.addPlaylist({{ $playlist->id }})"
                 title="Klik untuk menambah ke jadwal">
              <div class="flex items-center justify-between">
                <div class="min-w-0 flex-1">
                  <div class="text-[12px] font-semibold truncate" style="color:#e5e7eb">{{ $playlist->name }}</div>
                  <div class="text-[10px] flex items-center gap-2" style="color:#6b7280">
                    <span>{{ $playlist->mode ?? 'default' }}</span>
                    <span>· {{ $playlist->active_items_count ?? 0 }} trek</span>
                  </div>
                </div>
                <span class="text-lg shrink-0 ml-2">📋</span>
              </div>
            </div>
          @endforeach
        @else
          @php $tracks = $this->getTracks(); @endphp
          @forelse($tracks as $track)
            <div class="library-item border rounded px-2.5 py-2 cursor-pointer transition flex items-center justify-between"
                 style="border-color:var(--brand-border);background:var(--brand-darkest)"
                 x-on:click="$wire.addTrack({{ $track->id }})"
                 title="Klik untuk menambah ke jadwal">
              <div class="min-w-0 flex-1">
                <div class="text-[12px] font-semibold truncate" style="color:#e5e7eb">{{ $track->title }}</div>
                <div class="text-[10px] flex items-center gap-2" style="color:#6b7280">
                  <span>{{ $track->artist ?? '—' }}</span>
                  @if($track->album)
                    <span>· {{ $track->album }}</span>
                  @endif
                </div>
              </div>
              <div class="text-right shrink-0 ml-2">
                <div class="text-[11px] font-mono" style="color:#9ca3af">
                  @php
                    $secs = $track->duration ?? 0;
                    echo $secs > 3600 ? sprintf('%d:%02d:%02d', floor($secs/3600), floor(($secs%3600)/60), $secs%60) : sprintf('%d:%02d', floor($secs/60), $secs%60);
                  @endphp
                </div>
              </div>
            </div>
          @empty
            <div class="text-center py-6 text-xs" style="color:#52525b">Tidak ada item ditemukan</div>
          @endforelse
        @endif
      </div>

      {{-- Collapsed icons (shown when sidebar closed) --}}
      <div class="flex-1 flex flex-col items-center gap-3 py-3" x-show="!sidebarOpen">
        <button wire:click="$set('libraryTab', 'tracks')" class="text-lg" style="color:{{ $this->libraryTab === 'tracks' ? 'var(--brand-orange)' : '#6b7280' }}" title="Tracks">🎵</button>
        <button wire:click="$set('libraryTab', 'playlists')" class="text-lg" style="color:{{ $this->libraryTab === 'playlists' ? 'var(--brand-orange)' : '#6b7280' }}" title="Playlists">📋</button>
      </div>

      {{-- Toggle button at bottom --}}
      <div class="shrink-0 border-t" style="border-color:var(--brand-border)">
        <button class="sidebar-toggle w-full flex items-center justify-center py-2 text-xs"
                x-on:click="sidebarOpen = !sidebarOpen">
          <span x-show="sidebarOpen">◀ Sembunyikan</span>
          <span x-show="!sidebarOpen">▶ Buka</span>
        </button>
      </div>
    </div>

    {{-- RIGHT: Timeline / Tracklist --}}
    <div class="flex-1 rounded-xl shadow-sm border flex flex-col" style="background:var(--brand-panel);border-color:var(--brand-border)">
      {{-- Timeline header --}}
      <div class="shrink-0 border-b" style="border-color:var(--brand-border)">
        <div class="flex items-center justify-between px-4 py-2.5">
          <div class="flex items-center gap-3">
            <span class="text-xs font-bold uppercase tracking-wider" style="color:#d1d5db">📋 Cue Sheet</span>
            <span class="text-[10px] font-mono" style="color:#6b7280">{{ $this->getEntries()->count() }} item</span>
          </div>

          <div class="flex items-center gap-2">
            <div class="w-36 h-2 rounded-full overflow-hidden" style="background:var(--brand-darkest)">
              <div class="h-full transition-all duration-300 rounded-full"
                   style="width:{{ $this->getDurationPercent() }}%;background:{{ $this->getRemainingSeconds() < 0 ? '#ef4444' : ($this->getRemainingSeconds() < 300 ? '#fbbf24' : '#22c55e') }}"></div>
            </div>
            <span class="text-[10px] font-mono" style="{{ $this->getRemainingSeconds() < 0 ? 'color:#ef4444' : 'color:#22c55e' }}">
              @php $rem = $this->getRemainingSeconds(); @endphp
              @if($rem < 0)
                -{{ sprintf('%dh %02dm', floor(abs($rem)/3600), floor((abs($rem)%3600)/60)) }}
              @else
                +{{ sprintf('%dh %02dm', floor($rem/3600), floor(($rem%3600)/60)) }}
              @endif
            </span>
          </div>
        </div>

        <div class="flex text-[9px] font-semibold uppercase tracking-wider px-4 py-1.5 border-t" style="color:#6b7280;border-color:var(--brand-border);background:rgba(18,18,20,0.4)">
          <div class="w-6 shrink-0">#</div>
          <div class="w-14 shrink-0 text-right font-mono">Start</div>
          <div class="flex-1 min-w-0 pl-2">Judul</div>
          <div class="w-16 shrink-0 text-right font-mono">Length</div>
          <div class="w-12 shrink-0 text-center">Fade</div>
          <div class="w-16 shrink-0 text-right">Aksi</div>
        </div>
      </div>

      {{-- Entries --}}
      <div class="flex-1 overflow-y-auto">
        @php $runningStart = 0; @endphp
        @forelse($this->getEntries() as $entry)
          @php
            $startH = floor($runningStart / 3600);
            $startM = floor(($runningStart % 3600) / 60);
            $startS = $runningStart % 60;
            $startLabel = sprintf('%02d:%02d:%02d', $startH, $startM, $startS);
            $endTime = $runningStart + $entry->duration_seconds;
            $isLast = $loop->last;
            if (!$isLast) { $runningStart += $entry->duration_seconds; }
          @endphp
          <div class="entry-row flex items-center px-4 py-1.5 border-b text-[12px] transition animate-slide-up"
               style="border-color:rgba(46,46,53,0.4);{{ $entry->type === 'playlist' ? 'background:rgba(251,191,36,0.04)' : '' }}">
            <div class="w-6 shrink-0 text-[10px]" style="color:#52525b">{{ $entry->position }}</div>
            <div class="w-14 shrink-0 text-right font-mono text-[10px]" style="color:#71717a">{{ $startLabel }}</div>
            <div class="flex-1 min-w-0 pl-2 flex items-center gap-1.5">
              <span class="text-[10px] shrink-0">{{ $entry->icon ?? '🎵' }}</span>
              <div class="min-w-0">
                <div class="truncate font-medium" style="color:#e5e7eb">{{ $entry->title }}</div>
                @if($entry->artist)
                  <div class="text-[10px] truncate" style="color:#6b7280">{{ $entry->artist }}</div>
                @endif
              </div>
              @if($entry->type === 'playlist')
                <span class="text-[8px] px-1 py-0.5 rounded font-bold shrink-0" style="background:rgba(251,191,36,0.12);color:#fbbf24">PLAYLIST</span>
              @endif
              @if($entry->type === 'webstream')
                <span class="text-[8px] px-1 py-0.5 rounded font-bold shrink-0" style="background:rgba(56,189,248,0.12);color:#38bdf8">STREAM</span>
              @endif
            </div>
            <div class="w-16 shrink-0 text-right font-mono text-[11px]" style="color:#9ca3af">{{ $entry->duration_human ?? sprintf('%ds', $entry->duration_seconds) }}</div>
            <div class="w-12 shrink-0 text-center flex justify-center gap-0.5">
              <span class="text-[8px]" style="color:#6b7280">{{ $entry->fade_in ?? 0 }}</span>
            </div>
            <div class="w-16 shrink-0 text-right flex justify-end gap-0.5">
              <button wire:click="moveEntry({{ $entry->id }}, 'up')"
                      class="text-[10px] hover:text-white transition" style="color:#52525b">↑</button>
              <button wire:click="moveEntry({{ $entry->id }}, 'down')"
                      class="text-[10px] hover:text-white transition" style="color:#52525b">↓</button>
              <button wire:click="removeEntry({{ $entry->id }})" wire:confirm="Hapus item ini?"
                      class="text-[10px] hover:text-red-400 transition" style="color:#52525b">✕</button>
            </div>
          </div>
        @empty
          <div class="flex items-center justify-center flex-1 py-16 text-center">
            <div>
              <svg class="w-12 h-12 mx-auto mb-3" style="color:#3e3e4a" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
              </svg>
              <p class="text-sm font-medium mb-1" style="color:#52525b">Belum ada konten</p>
              <p class="text-xs mb-4" style="color:#3e3e4a">Klik item dari panel kiri untuk menambah ke jadwal</p>
              <span class="text-[11px] px-3 py-1.5 rounded inline-block" style="background:rgba(240,90,40,0.1);border:1px dashed var(--brand-orange);color:var(--brand-orange)">⬆ Tambah konten</span>
            </div>
          </div>
        @endforelse
      </div>

      {{-- Relay / Webstream Section --}}
      <div class="shrink-0 border-t px-4 py-3" style="border-color:var(--brand-border)">
        <div class="flex items-center gap-3">
          <span class="text-[10px] font-semibold uppercase tracking-wider shrink-0" style="color:#6b7280">🔗 Relay</span>
          <input type="url" wire:model="relayUrl" placeholder="https://stasiun-lain.stream/..."
                 class="flex-1 text-xs rounded px-2.5 py-1.5 border outline-none"
                 style="background:var(--brand-darkest);border-color:var(--brand-border);color:#e5e7eb">
          <button wire:click="addWebstream"
                  class="text-[10px] font-bold px-3 py-1.5 rounded transition whitespace-nowrap"
                  style="background:rgba(56,189,248,0.12);border:1px solid rgba(56,189,248,0.3);color:#38bdf8">+ Tambah Relay</button>
        </div>
      </div>

      {{-- Footer --}}
      <div class="shrink-0 border-t px-4 py-2 flex items-center justify-between text-[10px]" style="border-color:var(--brand-border);color:#6b7280">
        <span>
          Total: <span class="font-mono" style="color:#9ca3af">
            @php $total = $this->getTotalDurationSeconds(); @endphp
            {{ $total > 3600 ? sprintf('%d:%02d:%02d', floor($total/3600), floor(($total%3600)/60), $total%60) : sprintf('%d:%02d', floor($total/60), $total%60) }}
          </span>
          dari <span class="font-mono" style="color:#52525b">
            @php $alloc = $this->getScheduleDurationSeconds(); @endphp
            {{ $alloc > 3600 ? sprintf('%d:%02d:%02d', floor($alloc/3600), floor(($alloc%3600)/60), $alloc%60) : sprintf('%d:%02d', floor($alloc/60), $alloc%60) }}
          </span>
          alokasi
        </span>
        <span class="flex items-center gap-2">
          <span class="w-2 h-2 rounded-full" style="background:#22c55e"></span> Cukup
          <span class="w-2 h-2 rounded-full" style="background:#fbbf24"></span> Hampir
          <span class="w-2 h-2 rounded-full" style="background:#ef4444"></span> Overbooked
        </span>
      </div>
    </div>
  </div>

  <div id="toast-container" class="fixed bottom-6 right-6 space-y-2 z-50 pointer-events-none"></div>

  <script>
    function editor() {
      return {
        sidebarOpen: false,
        onair: true,
        showToast(message) {
          const c = document.getElementById('toast-container');
          const t = document.createElement('div');
          t.className = 'px-4 py-3 rounded-lg shadow-2xl flex items-center justify-between gap-3 transform translate-y-2 opacity-0 transition-all duration-300 text-xs font-medium pointer-events-auto';
          t.style.background = '#222227'; t.style.border = '1px solid rgba(240,90,40,0.4)'; t.style.color = '#e5e7eb';
          t.innerHTML = '<div class="flex-1">' + message + '</div><button class="hover:text-white shrink-0" style="color:#71717a" onclick="this.parentElement.remove()">X</button>';
          c.appendChild(t);
          setTimeout(() => t.classList.remove('translate-y-2','opacity-0'), 50);
          setTimeout(() => { t.classList.add('translate-y-2','opacity-0'); setTimeout(() => t.remove(), 300); }, 3500);
        }
      }
    }
  </script>
</div>
</div>
</x-filament-panels::page>
