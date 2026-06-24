<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio - {{ $station?->name ?? 'KBRBaik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen flex flex-col">
    <nav class="bg-gray-900 border-b border-gray-800 shadow-lg">
        <div class="max-w-4xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-lg font-bold hover:text-white">◀ Kembali</a>
            <span class="text-sm text-gray-400">Studio {{ $station?->name ?? '' }}</span>
        </div>
    </nav>

    <main class="flex-1 flex flex-col items-center justify-center px-4 py-8">
        <div class="w-full max-w-lg space-y-6">
            <div class="text-center">
                <h1 class="text-3xl font-bold">Studio Broadcast</h1>
                <p class="text-gray-400 text-sm mt-1">{{ $station?->name ?? 'KBRBaik' }}</p>
            </div>

            <div id="status-card" class="bg-gray-900 rounded-2xl p-8 shadow-xl border text-center">
                <div id="status-icon" class="w-16 h-16 mx-auto mb-4 rounded-full bg-gray-800 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                </div>
                <p id="status-text" class="text-gray-400">Klik GO LIVE untuk mulai siaran</p>
                <div id="meter" class="mt-4 h-2 bg-gray-800 rounded-full overflow-hidden hidden">
                    <div id="meter-fill" class="h-full bg-green-500 rounded-full transition-all" style="width:0%"></div>
                </div>
            </div>

            <div class="flex gap-3">
                <button id="live-btn" class="flex-1 py-4 rounded-xl font-bold text-lg bg-green-600 hover:bg-green-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    🎙 GO LIVE
                </button>
                <button id="stop-btn" class="flex-1 py-4 rounded-xl font-bold text-lg bg-red-600 hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    ⏹ STOP
                </button>
            </div>

            <p id="info" class="text-center text-xs text-gray-600">Pastikan browser mengizinkan akses mikrofon</p>
        </div>
    </main>

    <script>
        let ws = null;
        let audioCtx = null;
        let source = null;
        let processor = null;
        let stream = null;
        let isLive = false;
        let meterInterval = null;

        const stationSlug = "{{ $station?->slug ?? 'kbrbaik' }}";
        const statusEl = document.getElementById('status-text');
        const statusIcon = document.getElementById('status-icon');
        const meterEl = document.getElementById('meter');
        const meterFill = document.getElementById('meter-fill');
        const liveBtn = document.getElementById('live-btn');
        const stopBtn = document.getElementById('stop-btn');

        function setStatus(text, type) {
            statusEl.textContent = text;
            if (type === 'live') {
                statusIcon.innerHTML = '<svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="6" fill="currentColor"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4"/></svg>';
            } else if (type === 'error') {
                statusIcon.innerHTML = '<svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            } else {
                statusIcon.innerHTML = '<svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>';
            }
        }

        function updateMeter(level) {
            meterEl.classList.remove('hidden');
            meterFill.style.width = Math.min(100, level * 300) + '%';
        }

        async function goLive() {
            try {
                liveBtn.disabled = true;
                setStatus('Meminta akses mikrofon...', 'idle');

                stream = await navigator.mediaDevices.getUserMedia({
                    audio: {
                        echoCancellation: false,
                        noiseSuppression: false,
                        autoGainControl: false,
                        sampleRate: 44100,
                    }
                });

                setStatus('Menghubungkan ke server...', 'idle');

                ws = new WebSocket('wss://kbrbaik.live/ws/' + stationSlug);

                ws.onopen = () => {
                    setStatus('Terhubung, memulai siaran...', 'idle');

                    audioCtx = new (window.AudioContext || window.webkitAudioContext)({ sampleRate: 44100 });
                    source = audioCtx.createMediaStreamSource(stream);

                    var gainNode = audioCtx.createGain();
                    gainNode.gain.value = 0.7;

                    processor = audioCtx.createScriptProcessor(4096, 1, 1);

                    source.connect(gainNode);
                    gainNode.connect(processor);
                    processor.connect(audioCtx.destination);

                    isLive = true;
                    setStatus('🔴 ON AIR — Siaran langsung', 'live');
                    liveBtn.disabled = true;
                    stopBtn.disabled = false;

                    let meterAvg = 0;

                    processor.onaudioprocess = (e) => {
                        if (!isLive || ws.readyState !== WebSocket.OPEN) return;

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
                        updateMeter(meterAvg);

                        if (ws.readyState === WebSocket.OPEN) {
                            ws.send(buffer);
                        }
                    };
                };

                ws.onmessage = (e) => {
                    try {
                        const msg = JSON.parse(e.data);
                        if (msg.type === 'connected') {
                            setStatus('🔴 ON AIR — Siaran ke ' + msg.station, 'live');
                        }
                    } catch (err) {}
                };

                ws.onclose = () => {
                    if (isLive) stopLive();
                };

                ws.onerror = () => {
                    setStatus('Gagal terhubung ke server', 'error');
                    liveBtn.disabled = false;
                };

            } catch (err) {
                if (err.name === 'NotAllowedError') {
                    setStatus('Izin mikrofon ditolak', 'error');
                } else {
                    setStatus('Error: ' + err.message, 'error');
                }
                liveBtn.disabled = false;
            }
        }

        function stopLive() {
            isLive = false;
            stopBtn.disabled = true;

            if (processor) {
                processor.disconnect();
                processor = null;
            }
            if (audioCtx) {
                audioCtx.close().catch(() => {});
                audioCtx = null;
            }
            if (source) {
                source.disconnect();
                source = null;
            }
            if (stream) {
                stream.getTracks().forEach(t => t.stop());
                stream = null;
            }
            if (ws) {
                ws.close();
                ws = null;
            }

            setStatus('Siaran dihentikan', 'idle');
            meterEl.classList.add('hidden');
            meterFill.style.width = '0%';
            liveBtn.disabled = false;
        }

        liveBtn.addEventListener('click', goLive);
        stopBtn.addEventListener('click', stopLive);
    </script>
</body>
</html>
