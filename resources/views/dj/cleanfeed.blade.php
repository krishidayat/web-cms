<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cleanfeed - {{ $station?->name ?? 'KBRBaik' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen">
    <nav class="bg-gray-900 border-b border-gray-800 px-6 h-14 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('dj.dashboard') }}" class="text-gray-400 hover:text-white text-sm">← Dashboard</a>
            <span class="text-white font-bold">Cleanfeed Connection</span>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto p-6 space-y-6">
        <div class="bg-gray-900 rounded-xl p-6 border border-gray-800">
            <h2 class="text-xl font-bold mb-2">Apa itu Cleanfeed?</h2>
            <p class="text-gray-400 text-sm leading-relaxed">
                Cleanfeed adalah tool produksi audio berbasis browser untuk siaran jarak jauh. 
                Kamu bisa menghubungkan tamu atau kontributor dari mana saja lewat browser, dan audio-nya masuk langsung ke server radio.
            </p>
        </div>

        <div class="bg-gray-900 rounded-xl p-6 border border-gray-800">
            <h2 class="text-xl font-bold mb-4">Cara Koneksi</h2>
            <ol class="list-decimal list-inside space-y-3 text-sm text-gray-300">
                <li>Buka <a href="https://cleanfeed.net" target="_blank" class="text-blue-400 hover:underline">cleanfeed.net</a> di browser</li>
                <li>Pilih mode <strong>"Producer"</strong> atau buat room baru</li>
                <li>Di menu output settings, pilih <strong>"Custom Icecast"</strong></li>
                <li>Masukkan detail koneksi di bawah ini</li>
                <li>Klik Connect dan kamu sudah ON AIR</li>
            </ol>
        </div>

        <div class="bg-gray-900 rounded-xl p-6 border border-green-800/50">
            <h2 class="text-xl font-bold mb-4 text-green-400">Icecast Source Details</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span class="text-gray-400">Server</span>
                    <span class="text-green-400 font-mono text-lg font-bold select-all">kbrbaik.live</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span class="text-gray-400">Port</span>
                    <span class="text-green-400 font-mono text-lg font-bold select-all">8005</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span class="text-gray-400">Mount Point</span>
                    <span class="text-green-400 font-mono text-lg font-bold select-all">/radio.mp3</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-gray-800">
                    <span class="text-gray-400">Source Password</span>
                    <span class="text-green-400 font-mono text-lg font-bold select-all" id="pass-display">********</span>
                    <button onclick="togglePassClean()" class="text-xs text-blue-400 hover:underline ml-2">Show</button>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="text-gray-400">Format</span>
                    <span class="text-green-400 font-mono">MP3 (192kbps) / OGG</span>
                </div>
            </div>
            <button onclick="copyAllClean()" class="mt-6 w-full py-3 rounded-lg bg-green-600 hover:bg-green-700 font-bold transition">Copy All Connection Details</button>
        </div>

        <div class="bg-gray-900 rounded-xl p-6 border border-gray-800">
            <h2 class="text-xl font-bold mb-4">Quick Test</h2>
            <p class="text-gray-400 text-sm mb-4">Cek apakah stream sedang menerima source (ada DJ yang siaran):</p>
            <a href="https://radio.kbrbaik.live/status-8005.xsl" target="_blank" class="inline-block py-2 px-4 rounded-lg bg-gray-800 hover:bg-gray-700 text-sm transition">Check Icecast Status</a>
        </div>
    </div>

    <script>
        const pass = "WPZdX3Zy";
        let passHidden = true;

        function togglePassClean() {
            passHidden = !passHidden;
            document.getElementById('pass-display').textContent = passHidden ? '********' : pass;
        }

        function copyAllClean() {
            const text = 'Server: kbrbaik.live\nPort: 8005\nMount: /radio.mp3\nPassword: ' + pass + '\nFormat: MP3/OGG';
            navigator.clipboard.writeText(text).then(() => alert('Connection details copied!'));
        }
    </script>
</body>
</html>
