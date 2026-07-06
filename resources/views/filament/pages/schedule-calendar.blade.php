<x-filament-panels::page>
<div>
<style>
  :root{--brand-darkest:#121214;--brand-dark:#1a1a1e;--brand-panel:#222227;--brand-border:#2e2e35;--brand-orange:#f05a28;--brand-onair:#dc2626}
  ::-webkit-scrollbar{width:6px;height:6px}
  ::-webkit-scrollbar-track{background:#1a1a1e}
  ::-webkit-scrollbar-thumb{background:#3e3e4a;border-radius:3px}
  ::-webkit-scrollbar-thumb:hover{background:var(--brand-orange)}
  @keyframes pulse-red{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.7;transform:scale(.95)}}
  .animate-pulse-red{animation:pulse-red 2s infinite}
  @keyframes pulse-glow{0%,100%{box-shadow:0 0 5px rgba(220,38,38,0.3)}50%{box-shadow:0 0 15px rgba(220,38,38,0.6)}}
  .on-air-glow{animation:pulse-glow 2s infinite;border-color:var(--brand-onair)!important}
  @keyframes slide-up{0%{transform:translateY(10px);opacity:0}100%{transform:translateY(0);opacity:1}}
  .animate-slide-up{animation:slide-up .3s ease-out}
  @keyframes time-indicator{0%{opacity:.4}50%{opacity:1}100%{opacity:.4}}
  .time-indicator{animation:time-indicator 2s infinite}
  @keyframes dot-pulse{0%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(1.3)}100%{opacity:1;transform:scale(1)}}
  .dot-pulse{animation:dot-pulse 1.5s infinite}
  @keyframes progress-fill{0%{width:0%}}
  .progress-anim{animation:progress-fill 1s ease-out}
  .schedule-block{transition:all .2s ease}
  .schedule-block:hover{filter:brightness(1.15);transform:translateY(-1px)}
</style>

<div class="space-y-4" x-data="calendar()" wire:poll.30s="$refresh">
  {{-- Header --}}
  <div class="flex items-center justify-between gap-4 p-4 rounded-xl shadow-sm border" style="background:var(--brand-dark);border-color:var(--brand-border)">
    <div class="flex items-center gap-2">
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

    <a href="{{ \App\Filament\Resources\Schedules\ScheduleResource::getUrl('create') }}" style="background:var(--brand-orange)" class="text-white text-xs font-bold px-3 py-1.5 rounded hover:opacity-90 transition flex items-center gap-1.5">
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

      <div class="flex">
        <div class="shrink-0" style="width:50px"></div>
        @foreach($days as $day)
          <div class="flex-1 text-center border-x py-2 relative" style="border-color:var(--brand-border);{{ $day['isToday'] ? 'background:rgba(240,90,40,0.08)' : '' }}">
            <div class="text-[10px] font-semibold uppercase tracking-wider" style="color:#6b7280">{{ $this->viewMode === 'day' ? '' : Carbon\Carbon::parse($day['date'])->isoFormat('ddd') }}</div>
            <div class="text-base font-bold" style="{{ $day['isToday'] ? 'color:var(--brand-orange)' : 'color:#e5e7eb' }}">{{ Carbon\Carbon::parse($day['date'])->format('j') }}</div>
            @if($day['isToday'])
              <span class="absolute -top-1 -right-1 text-[8px] px-1 rounded-full" style="background:var(--brand-orange);color:white">Now</span>
            @endif
          </div>
        @endforeach
      </div>

      <div class="flex border-t" style="border-color:var(--brand-border);position:relative">
        <div class="shrink-0" style="width:50px;height:{{ $totalHeight }}px">
          @foreach($hours as $hour)
            <div class="text-[10px] text-right pr-1 font-mono" style="height:{{ $rowHeight }}px;line-height:{{ $rowHeight }}px;color:#52525b">{{ $hour }}</div>
          @endforeach
        </div>

        @foreach($days as $dayIndex => $day)
          @php
            $dayKey = strtolower(Carbon\Carbon::parse($day['date'])->format('l'));
            $daySchedules = array_filter($schedules, fn($s) => $s['day'] === $dayKey && $s['date'] === $day['date']);
          @endphp
          <div class="flex-1 relative border-x" style="border-color:var(--brand-border);height:{{ $totalHeight }}px;{{ $day['isToday'] ? 'background:rgba(240,90,40,0.03)' : '' }}"
               x-on:dragover.prevent="handleDragOver"
               x-on:drop="handleDrop($event, '{{ $dayKey }}')">
            @foreach($hours as $hour)
              <div class="border-b" style="border-color:rgba(46,46,53,0.4);height:{{ $rowHeight }}px"></div>
            @endforeach

            <div class="absolute left-0 right-0 z-30 pointer-events-none time-indicator" style="top:{{ $this->getCurrentTimePercent() / 100 * $totalHeight }}px">
              <div class="flex items-center gap-1">
                <span class="w-2 h-2 rounded-full shrink-0" style="background:var(--brand-red);box-shadow:0 0 8px var(--brand-red)"></span>
                <span style="background:var(--brand-red);width:100%;height:2px;opacity:.7"></span>
              </div>
            </div>

            @foreach($daySchedules as $schedule)
              @php
                $topPx = $schedule['top_pct'] / 100 * $totalHeight;
                $hPx = max($schedule['height_pct'] / 100 * $totalHeight, $rowHeight * 0.5);
                $showHasPlaylist = $schedule['has_playlist'] || $schedule['is_live'];
                $isOnAir = $schedule['is_currently_on'];
                $blockAccent = $isOnAir ? 'var(--brand-onair)' : ($schedule['color'] ?? '#0EA5E9');
              @endphp
              <div class="absolute left-0.5 right-0.5 rounded overflow-hidden shadow-sm cursor-pointer group transition-all schedule-block {{ $isOnAir ? 'on-air-glow' : '' }}"
                   style="top:{{ $topPx }}px;height:{{ $hPx }}px;border-left:3px solid {{ $blockAccent }};background:{{ $isOnAir ? 'rgba(220,38,38,0.15)' : ($schedule['color'] ?? '#0EA5E9') }}18;min-height:20px;z-index:{{ $isOnAir ? 20 : 10 }}"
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

  {{-- Bottom station bar (hidden by default) --}}
  <div class="fixed bottom-0 left-0 right-0 z-40 transition-all duration-300"
       :style="showStations ? 'transform:translateY(0)' : 'transform:translateY(calc(100% - 32px))'">
    {{-- Toggle handle --}}
    <div class="flex justify-center">
      <button x-on:click="showStations = !showStations"
              class="px-4 py-1 rounded-t-lg text-[10px] font-semibold border border-b-0 flex items-center gap-2"
              style="background:var(--brand-panel);border-color:var(--brand-border);color:#9ca3af">
        <span x-text="showStations ? '▼' : '▲'"></span>
        <span>Station</span>
        <span class="w-1.5 h-1.5 rounded-full" style="background:var(--brand-orange)"></span>
      </button>
    </div>
    {{-- Station icons --}}
    <div style="background:var(--brand-dark);border-top:1px solid var(--brand-border)">
      <div class="flex items-center justify-center gap-3 px-4 py-3">
        @foreach($this->getStations() as $station)
          <button wire:click="$set('stationId', '{{ $station->id }}')"
                  class="flex flex-col items-center gap-1 px-3 py-2 rounded-lg transition text-xs min-w-[64px]"
                  style="{{ $this->stationId == $station->id ? 'background:rgba(240,90,40,0.15);border:1px solid rgba(240,90,40,0.4);color:var(--brand-orange)' : 'background:var(--brand-panel);border:1px solid var(--brand-border);color:#9ca3af' }}">
            <span class="text-lg">{{ $station->slug === 'kbrbaik' ? '📻' : ($station->slug === 'suara-pgiw-jabar' ? '🎙' : '🎧') }}</span>
            <span class="text-[10px] font-medium whitespace-nowrap">{{ $station->name }}</span>
          </button>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Status badge --}}
  @php
    $station = $this->stationId ? \App\Models\Station::find($this->stationId) : null;
    $currentShow = $this->getNowPlaying();
  @endphp
  <div class="fixed bottom-4 right-4 z-30" style="margin-bottom:40px">
    <div class="rounded-xl shadow-2xl border px-4 py-2 flex items-center gap-3"
         style="background:rgba(34,197,94,0.12);border-color:rgba(34,197,94,0.4);backdrop-filter:blur(12px)">
      <span class="w-2 h-2 rounded-full bg-green-500 dot-pulse"></span>
      <span class="text-xs font-bold" style="color:#86efac">RADIO ONLINE</span>
      @if($currentShow)
        <span class="text-[10px]" style="color:#9ca3af">· {{ $currentShow['show_name'] }}</span>
      @endif
    </div>
  </div>

  <div id="toast-container" class="fixed bottom-6 right-6 space-y-2 z-50 pointer-events-none"></div>

  <script>
    function calendar() {
      return {
        showStations: false,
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
</div>
</x-filament-panels::page>
