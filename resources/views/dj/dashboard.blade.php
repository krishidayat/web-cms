<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJ Dashboard - {{ $station?->name ?? 'KBRBaik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen">
    <nav class="bg-gray-900 border-b border-gray-800 px-6 h-14 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-white text-sm">← Home</a>
            <span class="text-white font-bold">DJ Dashboard</span>
            <span class="text-xs text-gray-500">{{ $station?->name ?? '' }}</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-400">{{ auth()->user()->name }}</span>
            <a href="/admin/logout" class="text-xs text-red-400 hover:text-red-300">Logout</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-800">
                <h2 class="text-lg font-bold mb-4">Broadcast Console</h2>
                <div id="status" class="text-center py-8">
                    <div id="status-icon" class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-800 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                    </div>
                    <p id="status-text" class="text-gray-400">Siap siaran</p>
                    <div id="meter" class="mt-4 h-2 bg-gray-800 rounded-full overflow-hidden hidden">
                        <div id="meter-fill" class="h-full bg-green-500 rounded-full transition-all" style="width:0%"></div>
                    </div>
                    <div class="flex gap-3 mt-6 max-w-sm mx-auto">
                        <button id="live-btn" class="flex-1 py-3 rounded-lg font-bold bg-green-600 hover:bg-green-700 transition disabled:opacity-50">GO LIVE</button>
                        <button id="stop-btn" class="flex-1 py-3 rounded-lg font-bold bg-red-600 hover:bg-red-700 transition disabled:opacity-50" disabled>STOP</button>
                    </div>
                </div>
                <div id="log-box" class="mt-4 bg-gray-950 rounded-lg p-3 h-32 overflow-y-auto font-mono text-xs text-gray-500 hidden"></div>
            </div>

            <div class="bg-gray-900 rounded-xl p-6 border border-gray-800">
                <h2 class="text-lg font-bold mb-4">Stream Status</h2>
                <div id="nowplaying" class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-800">
                        <span class="text-gray-400">Lagu</span>
                        <span id="np-title" class="text-white">Memuat...</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-800">
                        <span class="text-gray-400">Artist</span>
                        <span id="np-artist" class="text-white">-</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-800">
                        <span class="text-gray-400">Listeners</span>
                        <span id="np-listeners" class="text-white">-</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-400">Stream URL</span>
                        <a id="np-url" href="#" class="text-blue-400 hover:text-blue-300 text-sm">radio.kbrbaik.live/stream.mp3</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-800">
                <h2 class="text-lg font-bold mb-4">Cleanfeed</h2>
                <p class="text-xs text-gray-500 mb-4">Hubungkan Cleanfeed.net ke server Icecast untuk remote broadcast.</p>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b border-gray-800">
                        <span class="text-gray-400">Server</span>
                        <span class="text-green-400 font-mono">kbrbaik.live</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-800">
                        <span class="text-gray-400">Port</span>
                        <span class="text-green-400 font-mono">8005</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-800">
                        <span class="text-gray-400">Mount</span>
                        <span class="text-green-400 font-mono">/radio.mp3</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-800">
                        <span class="text-gray-400">Password</span>
                        <span class="text-green-400 font-mono cursor-pointer" onclick="togglePass()" id="cf-pass">********</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-400">Format</span>
                        <span class="text-green-400 font-mono">MP3 / OGG</span>
                    </div>
                </div>
                <button onclick="copyCleanfeed()" class="mt-4 w-full py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-sm font-bold transition">Copy Connection Info</button>
            </div>

            <div class="bg-gray-900 rounded-xl p-6 border border-gray-800">
                <h2 class="text-lg font-bold mb-4">Quick Links</h2>
                <div class="space-y-2">
                    <a href="{{ route('dj.broadcast') }}" class="block w-full py-3 px-4 rounded-lg bg-gray-800 hover:bg-gray-700 text-sm transition">Full Broadcast Page</a>
                    <a href="{{ route('dj.cleanfeed') }}" class="block w-full py-3 px-4 rounded-lg bg-gray-800 hover:bg-gray-700 text-sm transition">Cleanfeed Details</a>
                    <a href="https://radio.kbrbaik.live" target="_blank" class="block w-full py-3 px-4 rounded-lg bg-gray-800 hover:bg-gray-700 text-sm transition">AzuraCast Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let ws = null, audioCtx = null, source = null, processor = null, stream = null;
        let isLive = false;

        const stationSlug = "{{ $station?->slug ?? 'kbrbaik' }}";
        const stationId = "1";
        const icecastPass = "WPZdX3Zy";

        function log(msg, type) {
            const box = document.getElementById('log-box');
            box.classList.remove('hidden');
            const d = new Date();
            const t = d.toLocaleTimeString();
            box.innerHTML += '<div class="log-' + (type || 'info') + '" style="color:' + (type === 'error' ? '#f87171' : type === 'success' ? '#34d399' : '#9ca3af') + '">[' + t + '] ' + msg + '</div>';
            box.scrollTop = box.scrollHeight;
        }

        function setStatus(text, type) {
            document.getElementById('status-text').textContent = text;
            const icon = document.getElementById('status-icon');
            if (type === 'live') {
                icon.innerHTML = '<svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="6" fill="currentColor"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4"/></svg>';
            } else if (type === 'error') {
                icon.innerHTML = '<svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            } else {
                icon.innerHTML = '<svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>';
            }
        }

        let cfHidden = true;
        function togglePass() {
            cfHidden = !cfHidden;
            document.getElementById('cf-pass').textContent = cfHidden ? '********' : icecastPass;
        }

        function copyCleanfeed() {
            const text = 'Server: kbrbaik.live\nPort: 8005\nMount: /radio.mp3\nPassword: ' + icecastPass + '\nFormat: MP3';
            navigator.clipboard.writeText(text).then(() => {
                log('Cleanfeed info copied!', 'success');
                alert('Connection info copied!');
            });
        }

        async function goLive() {
            try {
                document.getElementById('live-btn').disabled = true;
                setStatus('Meminta mikrofon...', 'idle');
                log('Requesting microphone...', 'info');

                stream = await navigator.mediaDevices.getUserMedia({
                    audio: { echoCancellation: false, noiseSuppression: false, autoGainControl: false, sampleRate: 48000 }
                });

                log('Microphone OK', 'success');

                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                await audioCtx.resume();

                source = audioCtx.createMediaStreamSource(stream);
                const gain = audioCtx.createGain();
                gain.gain.value = 0.7;
                processor = audioCtx.createScriptProcessor(4096, 1, 1);

                source.connect(gain);
                gain.connect(processor);
                processor.connect(audioCtx.destination);

                log('Connecting to server...', 'info');
                setStatus('Menghubungkan...', 'idle');

                ws = new WebSocket('wss://kbrbaik.live/ws/kbrbaik');

                let meterAvg = 0;

                ws.onopen = () => {
                    log('Connected!', 'success');
                    setStatus('ON AIR', 'live');
                    isLive = true;
                    document.getElementById('live-btn').disabled = true;
                    document.getElementById('stop-btn').disabled = false;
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
                    document.getElementById('meter').classList.remove('hidden');
                    document.getElementById('meter-fill').style.width = Math.min(100, meterAvg * 300) + '%';
                    ws.send(buffer);
                };

                ws.onclose = () => {
                    log('Disconnected', 'error');
                    if (isLive) stopLive();
                };

                ws.onerror = () => {
                    log('Connection failed', 'error');
                    setStatus('Gagal terhubung', 'error');
                    document.getElementById('live-btn').disabled = false;
                };

            } catch (err) {
                log('Error: ' + (err.message || err), 'error');
                setStatus(err.name === 'NotAllowedError' ? 'Mikrofon ditolak' : 'Error', 'error');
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
            setStatus('Siaran dihentikan', 'idle');
            document.getElementById('meter').classList.add('hidden');
            document.getElementById('meter-fill').style.width = '0%';
            document.getElementById('live-btn').disabled = false;
            log('Siaran dihentikan', 'info');
        }

        async function fetchNowPlaying() {
            try {
                const r = await fetch('https://radio.kbrbaik.live/api/nowplaying/' + stationId);
                const d = await r.json();
                const np = d.now_playing?.song || {};
                const listeners = d.listeners?.current || '-';
                document.getElementById('np-title').textContent = np.title || 'Tidak ada data';
                document.getElementById('np-artist').textContent = np.artist || '-';
                document.getElementById('np-listeners').textContent = listeners;
            } catch(e) {}
        }

        document.getElementById('live-btn').addEventListener('click', goLive);
        document.getElementById('stop-btn').addEventListener('click', stopLive);
        fetchNowPlaying();
        setInterval(fetchNowPlaying, 10000);
    </script>
</body>
</html>
