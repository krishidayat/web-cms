@php use Carbon\Carbon; @endphp
<div>
<style>
  :root {
    --brand-darkest: #121214; --brand-dark: #1a1a1e; --brand-panel: #222227;
    --brand-border: #2e2e35; --brand-red: #ef4444; --brand-orange: #f05a28;
    --brand-green: #22c55e; --brand-onair: #dc2626;
  }
  ::-webkit-scrollbar { width: 6px; height: 6px; }
  ::-webkit-scrollbar-track { background: #1a1a1e; }
  ::-webkit-scrollbar-thumb { background: #3e3e4a; border-radius: 3px; }
  ::-webkit-scrollbar-thumb:hover { background: var(--brand-orange); }
  @keyframes pulse-red { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.7;transform:scale(.95)} }
  .animate-pulse-red { animation: pulse-red 2s infinite; }
  @keyframes pulse-glow { 0%,100%{box-shadow:0 0 5px rgba(220,38,38,0.3),inset 0 0 20px rgba(220,38,38,0.05)} 50%{box-shadow:0 0 15px rgba(220,38,38,0.6),inset 0 0 30px rgba(220,38,38,0.1)} }
  .on-air-glow { animation: pulse-glow 2s infinite; border-color: var(--brand-onair) !important; }
  @keyframes slide-up { 0%{transform:translateY(10px);opacity:0} 100%{transform:translateY(0);opacity:1} }
  .animate-slide-up { animation: slide-up .3s ease-out; }
  @keyframes time-indicator { 0%{opacity:.4} 50%{opacity:1} 100%{opacity:.4} }
  .time-indicator { animation: time-indicator 2s infinite; }
  @keyframes dot-pulse { 0%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.3)} 100%{opacity:1;transform:scale(1)} }
  .dot-pulse { animation: dot-pulse 1.5s infinite; }
  @keyframes progress-fill { 0%{width:0%} }
  .progress-anim { animation: progress-fill 1s ease-out; }
  .schedule-block { transition: all .2s ease; }
  .schedule-block:hover { filter: brightness(1.15); transform: translateY(-1px); }
  .schedule-block.on-air { z-index: 20 !important; }
  .schedule-block.coming-next { z-index: 15 !important; }
</style>

<div class="space-y-4" x-data="calendar()" wire:poll.30s="$refresh">
  {{-- Header --}}
  <div class="flex items-center justify-between gap-4 p-4 rounded-xl shadow-sm border" style="background:var(--brand-dark);border-color:var(--brand-border)">
    <div class="flex items-center gap-3">
      <select wire:model.live="stationId" style="background:var(--brand-darkest);border-color:var(--brand-border);color:#e5e7eb" class="rounded-lg text-sm px-3 py-1.5 focus:outline-none focus:border-[var(--brand-orange)]">
        <option value="">Pilih Station</option>
        @foreach($this->getStations() as $station)
          <option value="{{ $station->id }}">{{ $station->name }}</option>
        @endforeach
      </select>
      @php $nowShow = $this->getNowPlaying(); @endphp
      @if($nowShow)
        <span class="flex items-center gap-1.5 px-2 py-1 rounded text-xs font-bold"
              style="background:rgba(220,38,38,0.15);border:1px solid rgba(220,38,38,0.3);color:#fca5a5">
          <span class="w-1.5 h-1.5 rounded-full bg-red-500 dot-pulse"></span>
          ON AIR: {{ $nowShow['show_name'] }}
        </span>
      @endif
    </div>

    <div class="flex items-center gap-2">
      <div class="flex rounded overflow-hidden border text-xs" style="border-color:var(--brand-border)">
        <button wire:click="$set('viewMode', 'day')" class="px-2.5 py-1 font-medium transition"
          style="{{ $this->viewMode === 'day' ? 'background:var(--brand-orange);color:white' : 'background:var(--brand-panel);color:#9ca3af' }}">Day</button>
        <button wire:click="$set('viewMode', 'week')" class="px-2.5 py-1 font-medium transition"
          style="{{ $this->viewMode === 'week' ? 'background:var(--brand-orange);color:white' : 'background:var(--brand-panel);color:#9ca3af' }}">Week</button>
      </div>

      <select wire:model.live="resolution" style="background:var(--brand-darkest);border-color:var(--brand-border);color:#9ca3af" class="rounded text-xs px-2 py-1">
        <option value="30">30m</option>
        <option value="60">60m</option>
      </select>

      <button wire:click="previousWeek" style="background:var(--brand-panel);border-color:var(--brand-border);color:#9ca3af" class="p-1.5 rounded hover:text-white transition text-sm leading-none">◀</button>
      <button wire:click="goToToday" style="background:var(--brand-panel);border-color:var(--brand-border);color:#e5e7eb" class="px-3 py-1 rounded text-xs hover:border-[var(--brand-orange)] transition font-medium">Today</button>
      <span class="text-sm font-medium min-w-[200px] text-center" style="color:#9ca3af">{{ $this->getWeekLabel() }}</span>
      <button wire:click="nextWeek" style="background:var(--brand-panel);border-color:var(--brand-border);color:#9ca3af" class="p-1.5 rounded hover:text-white transition text-sm leading-none">▶</button>
    </div>

    <a href="{{ \App\Filament\Resources\ScheduleResource::getUrl('create') }}" style="background:var(--brand-orange)" class="text-white text-xs font-bold px-3 py-1.5 rounded hover:opacity-90 transition flex items-center gap-1.5">
      <span>+</span> Tambah Jadwal
    </a>
  </div>

  {{-- Calendar Grid --}}
  <div class="overflow-x-auto rounded-xl shadow-sm border" style="background:var(--brand-panel);border-color:var(--brand-border)">
    <div class="min-w-[1000px] p-2">
      @php
        $days = $this->days;
        $hours = $this->getHours();
        $schedules = $this->getSchedules();
        $resolutionMin = (int) $this->resolution;
        $rowHeight = $resolutionMin === 30 ? 28 : 40;
        $totalHeight = count($hours) * $rowHeight;
      @endphp

      {{-- Day headers --}}
      <div class="flex">
        <div class="shrink-0" style="width:50px"></div>
        @foreach($days as $day)
          <div class="flex-1 text-center border-x py-2 relative" style="border-color:var(--brand-border);{{ $day['isToday'] ? 'background:rgba(240,90,40,0.08)' : '' }}">
            <div class="text-[10px] font-semibold uppercase tracking-wider" style="color:#6b7280">{{ $this->viewMode === 'day' ? '' : Carbon::parse($day['date'])->isoFormat('ddd') }}</div>
            <div class="text-base font-bold" style="{{ $day['isToday'] ? 'color:var(--brand-orange)' : 'color:#e5e7eb' }}">{{ Carbon::parse($day['date'])->format('j') }}</div>
            @if($day['isToday'])
              <span class="absolute -top-1 -right-1 text-[8px] px-1 rounded-full" style="background:var(--brand-orange);color:white">Now</span>
            @endif
          </div>
        @endforeach
      </div>

      {{-- Grid body --}}
      <div class="flex border-t" style="border-color:var(--brand-border);position:relative">
        <div class="shrink-0" style="width:50px;height:{{ $totalHeight }}px">
          @foreach($hours as $hour)
            <div class="text-[10px] text-right pr-1 font-mono" style="height:{{ $rowHeight }}px;line-height:{{ $rowHeight }}px;color:#52525b">{{ $hour }}</div>
          @endforeach
        </div>

        @foreach($days as $dayIndex => $day)
          @php
            $dayKey = strtolower(Carbon::parse($day['date'])->format('l'));
            $daySchedules = array_filter($schedules, fn($s) => $s['day'] === $dayKey && $s['date'] === $day['date']);
          @endphp
          <div class="flex-1 relative border-x" style="border-color:var(--brand-border);height:{{ $totalHeight }}px;{{ $day['isToday'] ? 'background:rgba(240,90,40,0.03)' : '' }}"
               x-on:dragover.prevent="handleDragOver"
               x-on:drop="handleDrop($event, '{{ $dayKey }}')">
            @foreach($hours as $hour)
              <div class="border-b" style="border-color:rgba(46,46,53,0.4);height:{{ $rowHeight }}px"></div>
            @endforeach

            @if($day['isToday'])
              <div class="absolute left-0 right-0 z-30 pointer-events-none time-indicator" style="top:{{ $this->getCurrentTimePercent() / 100 * $totalHeight }}px">
                <div class="flex items-center gap-1">
                  <span class="w-2 h-2 rounded-full shrink-0" style="background:var(--brand-red);box-shadow:0 0 8px var(--brand-red)"></span>
                  <span style="background:var(--brand-red);width:100%;height:2px;opacity:.7"></span>
                </div>
              </div>
            @endif

            @foreach($daySchedules as $schedule)
              @php
                $topPx = $schedule['top_pct'] / 100 * $totalHeight;
                $hPx = max($schedule['height_pct'] / 100 * $totalHeight, $rowHeight * 0.5);
                $showHasPlaylist = $schedule['has_playlist'] || $schedule['is_live'];
                $isOnAir = $schedule['is_currently_on'];
                $isNext = $schedule['is_coming_next'];
                $blockAccent = $isOnAir ? 'var(--brand-onair)' : ($schedule['color'] ?? '#0EA5E9');
              @endphp
              <div class="absolute left-0.5 right-0.5 rounded overflow-hidden shadow-sm cursor-pointer group transition-all schedule-block {{ $isOnAir ? 'on-air on-air-glow' : '' }} {{ $isNext ? 'coming-next' : '' }}"
                   style="top:{{ $topPx }}px;height:{{ $hPx }}px;border-left:3px solid {{ $blockAccent }};background:{{ $isOnAir ? 'rgba(220,38,38,0.15)' : ($schedule['color'] ?? '#0EA5E9') }}18;min-height:20px;z-index:{{ $isOnAir ? 20 : 10 }}"
                   draggable="true"
                   x-on:dragstart="handleDragStart($event, {{ $schedule['id'] }})"
                   x-on:click="openSchedule({{ $schedule['id'] }})"
                   title="{{ $schedule['show_name'] }} ({{ $schedule['start_label'] }} - {{ $schedule['end_label'] }})">
                <div class="flex items-center gap-1 px-1.5 py-0.5" style="height:100%">
                  <div class="min-w-0 flex-1">
                    <div class="text-[11px] font-semibold truncate flex items-center gap-1" style="color:{{ $isOnAir ? '#fca5a5' : $blockAccent }}">
                      @if($isOnAir)
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 dot-pulse shrink-0"></span>
                      @endif
                      {{ $schedule['show_name'] }}
                    </div>
                    <div class="text-[9px] truncate flex items-center gap-1" style="color:#71717a">
                      {{ $schedule['start_label'] }} - {{ $schedule['end_label'] }}
                      @if($schedule['genre'])
                        <span class="opacity-60">· {{ $schedule['genre'] }}</span>
                      @endif
                    </div>
                  </div>
                  @if($isOnAir)
                    <span class="shrink-0 text-[9px] font-bold animate-pulse-red" style="color:#fca5a5">LIVE</span>
                  @elseif($showHasPlaylist)
                    <span class="shrink-0 text-[10px] opacity-60 group-hover:opacity-100 transition" style="color:#9ca3af">⏱</span>
                  @endif
                  @if($schedule['is_live'] && !$isOnAir)
                    <span class="shrink-0 text-[9px] font-bold text-red-400 animate-pulse-red">LIVE</span>
                  @endif
                  <button class="shrink-0 opacity-0 group-hover:opacity-100 transition p-0.5 hover:text-red-400" style="color:#52525b"
                          x-on:click.stop="deleteSchedule({{ $schedule['id'] }})">✕</button>
                </div>
                @if($isOnAir)
                  @php
                    $nowTs = time();
                    $startTs = strtotime($day['date'] . ' ' . $schedule['start_time']);
                    $endTs = strtotime($day['date'] . ' ' . $schedule['end_time']);
                    if ($endTs <= $startTs) $endTs += 86400;
                    $progress = max(0, min(100, ($nowTs - $startTs) / max(1, $endTs - $startTs) * 100));
                  @endphp
                  <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-red-900/30">
                    <div class="h-full bg-red-500 progress-anim" style="width:{{ $progress }}%"></div>
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        @endforeach
      </div>
    </div>
  </div>

  @php
    $today = now();
    $todayKey = strtolower($today->format('l'));
    $todaySchedules = array_filter($schedules, fn($s) => $s['day'] === $todayKey && $s['date'] === $today->format('Y-m-d'));
    $todaySchedules = array_values($todaySchedules);
    $currentShow = collect($todaySchedules)->firstWhere('is_currently_on', true);
    $nextShow = collect($todaySchedules)->firstWhere('is_coming_next', true);
  @endphp

  <div class="rounded-xl shadow-sm border overflow-hidden" style="background:var(--brand-dark);border-color:var(--brand-border)">
    <div class="flex items-center justify-between px-4 py-2.5 border-b" style="border-color:var(--brand-border);background:var(--brand-panel)">
      <div class="flex items-center gap-2">
        <span class="text-xs font-bold uppercase tracking-wider" style="color:#d1d5db">📅 {{ $today->isoFormat('dddd, D MMMM YYYY') }}</span>
        <span class="text-[10px] font-mono" style="color:#f87171" x-init="$el.textContent = new Date().toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'})"></span>
        @if($currentShow)
          <span class="text-[9px] px-2 py-0.5 rounded font-bold animate-pulse-red flex items-center gap-1" style="background:rgba(220,38,38,0.2);color:#fca5a5;border:1px solid rgba(220,38,38,0.4)">
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 dot-pulse"></span>
            ON AIR
          </span>
        @else
          <span class="text-[9px] px-2 py-0.5 rounded font-medium" style="background:rgba(34,197,94,0.15);color:#86efac;border:1px solid rgba(34,197,94,0.3)">
            STANDBY
          </span>
        @endif
      </div>
      <div class="flex items-center gap-3 text-[10px]" style="color:#71717a">
        <span>{{ count($todaySchedules) }} blok</span>
        @if($nextShow)
          <span>Next: <strong style="color:#e5e7eb">{{ $nextShow['start_label'] }} {{ $nextShow['show_name'] }}</strong></span>
        @endif
      </div>
    </div>

    <div class="p-3 space-y-3 max-h-96 overflow-y-auto">
      @forelse($todaySchedules as $schedule)
        @php
          $accentColor = $schedule['is_currently_on'] ? 'var(--brand-onair)' : ($schedule['color'] ?? '#0EA5E9');
          $showHasPlaylist = $schedule['has_playlist'] || $schedule['is_live'];
        @endphp
        <div class="border rounded overflow-hidden animate-slide-up {{ $schedule['is_currently_on'] ? 'on-air-glow' : '' }}" style="border-color:{{ $schedule['is_currently_on'] ? 'rgba(220,38,38,0.4)' : 'var(--brand-border)' }};{{ $schedule['is_currently_on'] ? 'background:rgba(220,38,38,0.04)' : '' }}">
          <div class="flex items-center justify-between px-3 py-2 border-b" style="background:{{ $schedule['is_currently_on'] ? 'rgba(220,38,38,0.12)' : $accentColor }}18;border-color:{{ $schedule['is_currently_on'] ? 'rgba(220,38,38,0.3)' : $accentColor }}35">
            <div class="flex items-center gap-2 min-w-0 flex-1">
              @if($schedule['is_currently_on'])
                <span class="w-2 h-2 rounded-full shrink-0 dot-pulse" style="background:var(--brand-red);box-shadow:0 0 6px var(--brand-red)"></span>
              @else
                <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ $accentColor }}"></span>
              @endif
              <span class="text-xs font-bold uppercase tracking-wider truncate" style="color:{{ $schedule['is_currently_on'] ? '#fca5a5' : $accentColor }}">{{ $schedule['show_name'] }}</span>
              @if($schedule['is_currently_on'])
                <span class="text-[9px] px-1.5 py-0.5 rounded font-bold animate-pulse-red" style="background:rgba(220,38,38,0.2);color:#fca5a5">LIVE</span>
              @endif
              @if($schedule['genre'])
                <span class="text-[10px] px-1 rounded" style="background:{{ $accentColor }}15;color:{{ $accentColor }}">{{ $schedule['genre'] }}</span>
              @endif
            </div>
            <div class="flex items-center gap-2">
              @if($showHasPlaylist)
                <span class="text-[10px]" style="color:#9ca3af" title="Playlist terpasang">⏱</span>
              @endif
              <div class="text-[10px] font-mono shrink-0" style="color:{{ $schedule['is_currently_on'] ? '#fca5a5' : '#71717a' }}">{{ $schedule['start_label'] }} - {{ $schedule['end_label'] }}</div>
            </div>
          </div>

          @if($schedule['is_currently_on'])
            @php
              $nowTs = time();
              $startTs = strtotime($today->format('Y-m-d') . ' ' . $schedule['start_time']);
              $endTs = strtotime($today->format('Y-m-d') . ' ' . $schedule['end_time']);
              if ($endTs <= $startTs) $endTs += 86400;
              $progress = max(0, min(100, ($nowTs - $startTs) / max(1, $endTs - $startTs) * 100));
              $elapsed = $nowTs - $startTs;
              $remaining = $endTs - $nowTs;
            @endphp
            <div class="px-3 py-1.5 border-b" style="background:rgba(220,38,38,0.06);border-color:rgba(220,38,38,0.15)">
              <div class="flex items-center justify-between text-[10px] mb-1" style="color:#fca5a5">
                <span>🔴 LIVE</span>
                <span>{{ gmdate('H:i', max(0, $elapsed)) }} / {{ gmdate('H:i', max(0, $remaining)) }}</span>
              </div>
              <div class="w-full h-1.5 rounded-full overflow-hidden" style="background:rgba(220,38,38,0.2)">
                <div class="h-full rounded-full progress-anim" style="width:{{ $progress }}%;background:linear-gradient(90deg, #ef4444, #dc2626)"></div>
              </div>
            </div>
          @endif

          <div class="flex items-center justify-center p-4" style="background:var(--brand-panel);border:2px dashed rgba(46,46,53,0.6);border-radius:4px;margin:6px">
            <div class="text-center" style="color:#52525b">
              <svg class="w-6 h-6 mx-auto mb-1 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
              <p class="text-xs">{{ $schedule['duration_minutes'] }} menit</p>
              @if($schedule['playlist_mode'])
                <p class="text-[10px] mt-0.5 opacity-60">{{ $schedule['playlist_mode'] }}</p>
              @endif
            </div>
          </div>

          <div class="px-3 py-1.5 flex justify-between items-center text-[10px]" style="{{ $schedule['is_currently_on'] ? 'background:rgba(220,38,38,0.08);border-top:1px solid rgba(220,38,38,0.2)' : 'background:rgba(251,191,36,0.06);border-top:1px solid rgba(251,191,36,0.12)' }}">
            <span class="flex items-center gap-1" style="{{ $schedule['is_currently_on'] ? 'color:#fca5a5' : 'color:#fbbf24' }}">
              @if($schedule['is_currently_on'])
                <span>🔴 Sedang mengudara</span>
              @elseif($showHasPlaylist)
                <span>✅ Playlist terpasang</span>
              @else
                <span>⚠️ Belum ada track dijadwalkan</span>
              @endif
            </span>
            <a href="{{ url('admin/schedule-content/' . $schedule['id']) }}" class="font-semibold underline" style="color:var(--brand-orange)">Atur →</a>
          </div>
        </div>
      @empty
        <div class="text-center py-8" style="color:#52525b">
          <p class="text-sm font-medium mb-1">Tidak ada jadwal untuk hari ini</p>
          <p class="text-xs">Pilih station atau buat jadwal baru</p>
        </div>
      @endforelse
    </div>
  </div>

  @php
    $station = $this->stationId ? \App\Models\Station::find($this->stationId) : null;
    $isStreaming = $station && $station->is_live;
  @endphp
  <div class="fixed bottom-4 right-4 z-50">
    <div class="rounded-xl shadow-2xl border px-4 py-2 flex items-center gap-3"
         style="background:{{ $isStreaming ? 'rgba(34,197,94,0.12)' : 'rgba(220,38,38,0.12)' }};border-color:{{ $isStreaming ? 'rgba(34,197,94,0.4)' : 'rgba(220,38,38,0.4)' }};backdrop-filter:blur(12px)">
      <span class="w-2 h-2 rounded-full {{ $isStreaming ? 'bg-green-500' : 'bg-red-500' }} {{ $isStreaming ? '' : 'dot-pulse' }}"></span>
      <span class="text-xs font-bold" style="color:{{ $isStreaming ? '#86efac' : '#fca5a5' }}">
        RADIO {{ $isStreaming ? 'ONLINE' : 'OFFLINE' }}
      </span>
      @if($currentShow && $isStreaming)
        <span class="text-[10px]" style="color:#9ca3af">· {{ $currentShow['show_name'] }}</span>
      @endif
    </div>
  </div>

  <div id="toast-container" class="fixed bottom-6 right-6 space-y-2 z-50 pointer-events-none" style="bottom:80px"></div>

  <script>
    function calendar() {
      return {
        dragId: null,
        handleDragStart(event, id) { this.dragId = id; event.dataTransfer.effectAllowed = 'move'; event.dataTransfer.setData('text/plain', id); },
        handleDragOver(event) { event.dataTransfer.dropEffect = 'move'; },
        handleDrop(event, dayOfWeek) {
          if (!this.dragId) return;
          const col = event.currentTarget, rect = col.getBoundingClientRect();
          const y = event.clientY - rect.top;
          const totalH = col.offsetHeight;
          const pct = y / totalH * 1440;
          const hour = Math.floor(pct / 60);
          const minute = Math.round(pct % 60 / 15) * 15;
          const time = String(hour).padStart(2,'0') + ':' + String(minute).padStart(2,'0');
          $wire.updateSchedule(this.dragId, dayOfWeek, time);
          this.dragId = null;
          this.showToast('Jadwal diperbarui');
        },
        openSchedule(id) { window.location.href = '/admin/schedule-content/' + id; },
        deleteSchedule(id) { if (confirm('Hapus jadwal ini?')) { $wire.deleteSchedule(id); this.showToast('Jadwal dihapus'); } },
        showToast(message) {
          const c = document.getElementById('toast-container');
          const t = document.createElement('div');
          t.className = 'px-4 py-3 rounded-lg shadow-2xl flex items-center justify-between gap-3 transform translate-y-2 opacity-0 transition-all duration-300 text-xs font-medium pointer-events-auto';
          t.style.background = '#222227'; t.style.border = '1px solid rgba(240,90,40,0.4)'; t.style.color = '#e5e7eb';
          t.innerHTML = '<div class="flex-1">' + message + '</div><button class="hover:text-white shrink-0" style="color:#71717a" onclick="this.parentElement.remove()">X</button>';
          c.appendChild(t);
          setTimeout(() => { t.classList.remove('translate-y-2','opacity-0'); }, 50);
          setTimeout(() => { t.classList.add('translate-y-2','opacity-0'); setTimeout(() => t.remove(), 300); }, 3500);
        }
      }
    }
  </script>
</div>
