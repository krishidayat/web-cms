<div id="master-header">
  <div class="mh-logo">mic Studio</div>
  <img class="mh-album-art" id="mh-album-art" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='52' height='52'%3E%3Crect width='52' height='52' fill='%23333'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' fill='%23777' font-size='22'%3E&#9835;%3C/text%3E%3C/svg%3E" alt="">
  <div class="mh-np-block">
    <div class="mh-prev-next">
      <div class="mh-prev">
        <div class="mh-label">PREV</div>
        <div class="mh-time" id="mh-prev">—</div>
      </div>
      <div class="mh-next">
        <div class="mh-label">NEXT</div>
        <div class="mh-time" id="mh-next">—</div>
      </div>
    </div>
    <div class="mh-cur">
      <div class="mh-title" id="mh-title">{{ $nowPlaying['title'] ?? 'Offline' }}</div>
      <div class="mh-artist" id="mh-artist">{{ $nowPlaying['artist'] ?? '' }}</div>
    </div>
    <div class="mh-progress-wrap">
      <div class="mh-progress-row">
        <span class="mh-progress-label" id="mh-elapsed">0:00 / 0:00</span>
        <div class="mh-bar-bg"><div class="mh-bar-fill bar-track" id="mh-bar-track" style="width:0%"></div></div>
      </div>
      <div class="mh-progress-row">
        <span class="mh-progress-label" id="mh-show-label">Show —</span>
        <div class="mh-bar-bg"><div class="mh-bar-fill bar-show" id="mh-bar-show" style="width:0%"></div></div>
      </div>
    </div>
    <div class="mh-listeners" id="mh-listeners">{{ $nowPlaying['listeners'] ?? 0 }} pendengar</div>
  </div>
  <div class="mh-onair" id="mh-onair" style="{{ isset($nowPlaying['online']) && $nowPlaying['online'] ? '' : 'background:#555' }}">
    {{ isset($nowPlaying['online']) && $nowPlaying['online'] ? 'ON AIR' : 'OFFLINE' }}
  </div>
  <div class="mh-clock">
    <div id="mh-clock">00:00</div>
    <div class="mh-clock-date" id="mh-clock-date"></div>
  </div>
</div>

@push('styles')
<style>
#master-header{background:#3d3d3d;border-bottom:2px solid #555;padding:6px 12px;display:flex;align-items:center;gap:10px;flex-shrink:0;min-height:80px}
#master-header .mh-logo{font-size:14px;font-weight:700;color:#ff5d1a;white-space:nowrap;min-width:90px}
#master-header .mh-album-art{width:52px;height:52px;background:#222;border:1px solid #555;border-radius:2px;flex-shrink:0;object-fit:cover}
.mh-np-block{flex:1;min-width:0}
.mh-label{font-size:9px;color:#9b9b9b;text-transform:uppercase;letter-spacing:.5px}
.mh-prev-next{display:flex;gap:16px;margin-bottom:2px}
.mh-prev,.mh-next{min-width:0}
.mh-cur{margin-bottom:4px}
.mh-title{font-size:13px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#fff}
.mh-artist{font-size:11px;color:#c4c4c4;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.mh-time{font-size:10px;color:#9b9b9b}
.mh-progress-wrap{margin-top:3px}
.mh-progress-row{display:flex;align-items:center;gap:6px;margin-bottom:2px}
.mh-bar-bg{flex:1;height:4px;background:#1a1a1a;border-radius:2px;overflow:hidden}
.mh-bar-fill{height:100%;border-radius:2px;transition:width .5s linear}
#master-header .bar-track{background:#f97202}
#master-header .bar-show{background:#02cef9}
.mh-progress-label{font-size:9px;color:#9b9b9b;white-space:nowrap;min-width:70px}
.mh-onair{background:#d40000;color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:3px;letter-spacing:1px;flex-shrink:0}
.mh-clock{text-align:right;flex-shrink:0;min-width:70px}
#mh-clock{font-size:22px;font-weight:700;color:#fff;font-variant-numeric:tabular-nums}
.mh-clock-date{font-size:9px;color:#9b9b9b}
.mh-listeners{font-size:9px;color:#9b9b9b;text-align:center}
</style>
@endpush

@push('scripts')
<script>
// ── CLOCK ──
function mhUpdateClock() {
  const now = new Date();
  document.getElementById('mh-clock').textContent =
    now.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
  document.getElementById('mh-clock-date').textContent =
    now.toLocaleDateString('id-ID', {weekday:'short',day:'numeric',month:'short'});
}
mhUpdateClock(); setInterval(mhUpdateClock, 1000);

// ── NOW PLAYING POLLING ──
function mhPollNowPlaying() {
  fetch('/manage/now-playing', {headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(r => r.json()).then(d => {
      document.getElementById('mh-title').textContent = d.title || '';
      document.getElementById('mh-artist').textContent = d.artist || '';
      document.getElementById('mh-listeners').textContent = (d.listeners || 0) + ' pendengar';
      const badge = document.getElementById('mh-onair');
      badge.textContent = d.online ? 'ON AIR' : 'OFFLINE';
      badge.style.background = d.online ? '#d40000' : '#555';
    }).catch(()=>{});
}
setInterval(mhPollNowPlaying, 5000);

// ── SHOW PROGRESS ──
let mhShowStartMin = 0, mhShowEndMin = 0;

function mhFetchSchedules() {
  fetch('/manage/schedules/today-with-tracks', {headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(r => r.json()).then(data => {
      const now = new Date();
      const nowMin = now.getHours() * 60 + now.getMinutes();
      let found = false;
      (data || []).forEach(s => {
        const parts = (s.start_time || '00:00').split(':');
        const startMin = parseInt(parts[0]) * 60 + parseInt(parts[1]);
        const parts2 = (s.end_time || '00:00').split(':');
        const endMin = parseInt(parts2[0]) * 60 + parseInt(parts2[1]);
        if (nowMin >= startMin && nowMin < endMin) {
          mhShowStartMin = startMin;
          mhShowEndMin = endMin;
          document.getElementById('mh-show-label').textContent = s.name || 'Show';
          found = true;
        }
      });
      if (!found) {
        mhShowStartMin = 0;
        mhShowEndMin = 0;
        document.getElementById('mh-show-label').textContent = 'Show —';
        document.getElementById('mh-bar-show').style.width = '0%';
      }
    }).catch(() => {});
}
setInterval(mhFetchSchedules, 30000);
mhFetchSchedules();

function mhUpdateShowProgress() {
  if (!mhShowStartMin || !mhShowEndMin) return;
  const now = new Date();
  const curMin = now.getHours() * 60 + now.getMinutes() + now.getSeconds() / 60;
  const total = mhShowEndMin - mhShowStartMin;
  const elapsed = curMin - mhShowStartMin;
  const pct = total > 0 ? Math.min(100, Math.max(0, (elapsed / total) * 100)) : 0;
  document.getElementById('mh-bar-show').style.width = pct + '%';
  const rem = Math.max(0, mhShowEndMin - curMin);
  const remH = Math.floor(rem / 60), remM = Math.floor(rem % 60);
  document.getElementById('mh-show-label').textContent = 'Show ' + (remH ? remH + 'j ' : '') + remM + 'm lagi';
}
setInterval(mhUpdateShowProgress, 5000);
</script>
@endpush
