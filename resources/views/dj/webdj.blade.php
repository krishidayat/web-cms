<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Broadcast - {{ $station?->name ?? 'KBRBaik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen flex flex-col">
    <nav class="bg-gray-900 border-b border-gray-800 px-6 h-14 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('dj.dashboard') }}" class="text-gray-400 hover:text-white text-sm">← Dashboard</a>
            <span class="text-white font-bold">Broadcast Studio</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-gray-600" id="nav-indicator"></span>
            <span class="text-sm text-gray-400" id="nav-status">Offline</span>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-lg space-y-8">
            <div class="text-center">
                <h1 class="text-3xl font-bold">Broadcast Studio</h1>
                <p class="text-gray-400 text-sm mt-1">{{ $station?->name ?? 'KBRBaik' }}</p>
            </div>

            <div id="status-card" class="bg-gray-900 rounded-2xl p-8 border text-center">
                <div id="status-icon" class="w-24 h-24 mx-auto mb-6 rounded-full bg-gray-800 flex items-center justify-center transition-all duration-500">
                    <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                </div>
                <p id="status-text" class="text-gray-400 text-lg">Siap — Klik GO LIVE untuk mulai</p>
                <div id="meter-container" class="mt-6 space-y-2 hidden">
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Volume</span>
                        <span id="meter-pct">0%</span>
                    </div>
                    <div class="h-3 bg-gray-800 rounded-full overflow-hidden">
                        <div id="meter-fill" class="h-full bg-gradient-to-r from-green-500 via-yellow-500 to-red-500 rounded-full transition-all duration-75" style="width:0%"></div>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button id="live-btn" class="flex-1 py-5 rounded-xl font-bold text-xl bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-500 hover:to-emerald-500 transition-all disabled:opacity-30 disabled:cursor-not-allowed shadow-lg shadow-green-900/50">
                    GO LIVE
                </button>
                <button id="stop-btn" class="flex-1 py-5 rounded-xl font-bold text-xl bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 transition-all disabled:opacity-30 disabled:cursor-not-allowed shadow-lg shadow-red-900/50" disabled>
                    STOP
                </button>
            </div>

            <div id="log-box" class="bg-gray-900 rounded-xl p-4 h-40 overflow-y-auto font-mono text-xs leading-relaxed hidden border border-gray-800">
                <div class="text-gray-600 mb-2 text-xs font-sans font-bold uppercase tracking-wider">Event Log</div>
            </div>

            <p class="text-center text-xs text-gray-600">Browser harus mengizinkan akses mikrofon (HTTPS required)</p>
        </div>
    </main>

    <script>
        let ws = null, audioCtx = null, source = null, processor = null, stream = null;
        let isLive = false;

        function log(msg, type) {
            const box = document.getElementById('log-box');
            box.classList.remove('hidden');
            const d = new Date();
            const t = d.toLocaleTimeString();
            const colors = { error: '#f87171', success: '#34d399', warn: '#fbbf24', info: '#60a5fa' };
            box.innerHTML += '<div style="color:' + (colors[type] || '#9ca3af') + '">[' + t + '] ' + msg + '</div>';
            box.scrollTop = box.scrollHeight;
        }

        function setStatus(text, type) {
            document.getElementById('status-text').textContent = text;
            document.getElementById('nav-status').textContent = type === 'live' ? 'ON AIR' : 'Offline';
            document.getElementById('nav-indicator').className = 'w-2 h-2 rounded-full ' + (type === 'live' ? 'bg-green-500 animate-pulse' : 'bg-gray-600');
            const icon = document.getElementById('status-icon');
            if (type === 'live') {
                icon.className = 'w-24 h-24 mx-auto mb-6 rounded-full bg-green-900/50 flex items-center justify-center ring-4 ring-green-500/30 transition-all duration-500';
                icon.innerHTML = '<svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="6" fill="currentColor"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4"/></svg>';
            } else if (type === 'error') {
                icon.className = 'w-24 h-24 mx-auto mb-6 rounded-full bg-red-900/50 flex items-center justify-center ring-4 ring-red-500/30 transition-all duration-500';
                icon.innerHTML = '<svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            } else {
                icon.className = 'w-24 h-24 mx-auto mb-6 rounded-full bg-gray-800 flex items-center justify-center transition-all duration-500';
                icon.innerHTML = '<svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>';
            }
        }

        async function goLive() {
            try {
                document.getElementById('live-btn').disabled = true;
                setStatus('Meminta akses mikrofon...', '');
                log('Meminta akses mikrofon...', 'info');

                stream = await navigator.mediaDevices.getUserMedia({
                    audio: { echoCancellation: false, noiseSuppression: false, autoGainControl: false, sampleRate: 48000 }
                });

                log('Mikrofon aktif', 'success');

                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                await audioCtx.resume();

                source = audioCtx.createMediaStreamSource(stream);
                const gain = audioCtx.createGain();
                gain.gain.value = 0.8;
                processor = audioCtx.createScriptProcessor(4096, 1, 1);

                source.connect(gain);
                gain.connect(processor);
                processor.connect(audioCtx.destination);

                log('Connecting...', 'info');
                setStatus('Menghubungkan...', '');

                ws = new WebSocket('wss://kbrbaik.live/ws/kbrbaik');
                let meterAvg = 0;

                ws.onopen = () => {
                    log('Terhubung!', 'success');
                    setStatus('ON AIR', 'live');
                    isLive = true;
                    document.getElementById('live-btn').disabled = true;
                    document.getElementById('stop-btn').disabled = false;
                    document.getElementById('meter-container').classList.remove('hidden');
                };

                processor.onaudioprocess = (e) => {
                    if (!isLive || !ws || ws.readyState !== WebSocket.OPEN) return;
                    const input = e.inputBuffer.getChannelData(0);
                    const buffer = new ArrayBuffer(input.length * 2);
                    const view = new DataView(buffer);
                    let sum = 0;
                    for (let i = 0; i < input.length; i++) {
                        let s = Math.max(-1, Math.min(1, input[i]));
                        view.setInt16(i * 2, s * 0x7fff, true);
                        sum += Math.abs(s);
                    }
                    meterAvg = meterAvg * 0.7 + (sum / input.length) * 0.3;
                    const pct = Math.min(100, Math.round(meterAvg * 300));
                    document.getElementById('meter-fill').style.width = pct + '%';
                    document.getElementById('meter-pct').textContent = pct + '%';
                    ws.send(buffer);
                };

                ws.onclose = () => {
                    log('Terputus', 'error');
                    if (isLive) stopLive();
                };

                ws.onerror = () => {
                    log('Gagal konek', 'error');
                    setStatus('Koneksi gagal', 'error');
                    document.getElementById('live-btn').disabled = false;
                };

            } catch (err) {
                log('Error: ' + (err.message || err), 'error');
                setStatus(err.name === 'NotAllowedError' ? 'Izin mikrofon ditolak' : 'Error', 'error');
                document.getElementById('live-btn').disabled = false;
            }
        }

        function stopLive() {
            isLive = false;
            document.getElementById('stop-btn').disabled = true;
            if (processor) { processor.disconnect(); processor = null; }
            if (audioCtx) { audioCtx.close().catch(()=>{}); audioCtx = null; }
            if (source) { source.disconnect(); source = null; }
            if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
            if (ws) { ws.close(); ws = null; }
            setStatus('Siaran dihentikan', '');
            document.getElementById('meter-container').classList.add('hidden');
            document.getElementById('meter-fill').style.width = '0%';
            document.getElementById('meter-pct').textContent = '0%';
            document.getElementById('live-btn').disabled = false;
        }

        document.getElementById('live-btn').addEventListener('click', goLive);
        document.getElementById('stop-btn').addEventListener('click', stopLive);
        log('Broadcast studio siap', 'info');
    </script>
</body>
</html>
