<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kredensi - {{ $station?->name ?? "KBRBaik" }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-sky-400 via-sky-500 to-sky-700 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <img src="{{ asset("images/kbrbaik-logo.png") }}" alt="KBRBaik" class="h-14 mx-auto">
            <h1 class="text-2xl font-bold text-white mt-4">Kredensi Anggota Studio</h1>
            <p class="text-sky-200 text-sm mt-1">Masuk atau daftar untuk mengelola konten</p>
        </div>

        @if (session("error"))
        <div class="bg-red-500/10 border border-red-400/30 text-red-200 px-4 py-3 rounded-lg text-sm mb-4">{{ session("error") }}</div>
        @endif
        @if (session("success"))
        <div class="bg-green-500/10 border border-green-400/30 text-green-200 px-4 py-3 rounded-lg text-sm mb-4">{{ session("success") }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="flex border-b border-gray-200 mb-6">
                <button onclick="switchTab('email')" id="tab-email" class="flex-1 pb-3 text-sm font-semibold text-sky-600 border-b-2 border-sky-600 transition">Email</button>
                <button onclick="switchTab('phone')" id="tab-phone" class="flex-1 pb-3 text-sm font-semibold text-gray-400 border-b-2 border-transparent transition">Nomor HP</button>
            </div>

            <div id="panel-email">
                <form method="POST" action="{{ route("kredensi.login") }}">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none" placeholder="email@contoh.com">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                            <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none" placeholder="Password">
                        </div>
                        <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-3 rounded-xl font-semibold text-sm transition">Masuk</button>
                    </div>
                </form>
            </div>

            <div id="panel-phone" class="hidden">
                <div id="phone-step">
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor Handphone</label>
                            <input type="tel" id="phone-input" class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none" placeholder="08XXXXXXXXX">
                        </div>
                        <button onclick="sendOtp()" id="send-otp-btn" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-3 rounded-xl font-semibold text-sm transition">Kirim OTP</button>
                    </div>
                </div>

                <div id="otp-step" class="hidden">
                    <div class="space-y-5">
                        <p class="text-sm text-gray-600">Kode OTP telah dikirim ke <strong id="otp-phone-display"></strong></p>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode OTP</label>
                            <input type="text" id="otp-input" maxlength="6" class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none text-center text-2xl tracking-widest" placeholder="000000">
                        </div>
                        <button onclick="verifyOtp()" id="verify-otp-btn" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-semibold text-sm transition">Verifikasi OTP</button>
                        <p class="text-center text-xs text-gray-400">
                            <button onclick="resetPhone()" class="text-sky-600 hover:underline">Ganti nomor</button>
                        </p>
                    </div>
                </div>
            </div>

            <p class="text-center text-xs text-gray-400 mt-6">Belum punya akun? Masukkan nomor HP, OTP akan dikirim untuk verifikasi.</p>
        </div>
    </div>

    <script>
    function switchTab(tab) {
        var e = document.getElementById('tab-email');
        var p = document.getElementById('tab-phone');
        e.className = 'flex-1 pb-3 text-sm font-semibold ' + (tab === 'email' ? 'text-sky-600 border-b-2 border-sky-600' : 'text-gray-400 border-b-2 border-transparent');
        p.className = 'flex-1 pb-3 text-sm font-semibold ' + (tab === 'phone' ? 'text-sky-600 border-b-2 border-sky-600' : 'text-gray-400 border-b-2 border-transparent');
        document.getElementById('panel-email').className = tab === 'email' ? '' : 'hidden';
        document.getElementById('panel-phone').className = tab === 'phone' ? '' : 'hidden';
    }

    function sendOtp() {
        var phone = document.getElementById('phone-input').value.trim();
        if (!phone) { alert('Masukkan nomor handphone'); return; }

        var btn = document.getElementById('send-otp-btn');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        fetch('{{ route("kredensi.send-otp") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ phone: phone })
        })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.success) {
                document.getElementById('phone-step').className = 'hidden';
                document.getElementById('otp-step').className = '';
                document.getElementById('otp-phone-display').textContent = phone;
            } else {
                alert(d.message || 'Gagal mengirim OTP');
                btn.disabled = false;
                btn.textContent = 'Kirim OTP';
            }
        })
        .catch(function() {
            alert('Terjadi kesalahan');
            btn.disabled = false;
            btn.textContent = 'Kirim OTP';
        });
    }

    function verifyOtp() {
        var phone = document.getElementById('otp-phone-display').textContent;
        var code = document.getElementById('otp-input').value.trim();
        if (!code) { alert('Masukkan kode OTP'); return; }

        var btn = document.getElementById('verify-otp-btn');
        btn.disabled = true;
        btn.textContent = 'Memverifikasi...';

        fetch('{{ route("kredensi.verify-otp") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ phone: phone, code: code })
        })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.success) {
                window.location.href = d.redirect || '{{ route("kredensi.profil") }}';
            } else if (d.register) {
                window.location.href = '{{ route("kredensi.register") }}?phone=' + encodeURIComponent(phone);
            } else {
                alert(d.message || 'Kode OTP salah');
                btn.disabled = false;
                btn.textContent = 'Verifikasi OTP';
            }
        })
        .catch(function() {
            alert('Terjadi kesalahan');
            btn.disabled = false;
            btn.textContent = 'Verifikasi OTP';
        });
    }

    function resetPhone() {
        document.getElementById('phone-step').className = '';
        document.getElementById('otp-step').className = 'hidden';
        document.getElementById('send-otp-btn').disabled = false;
        document.getElementById('send-otp-btn').textContent = 'Kirim OTP';
    }
    </script>
</body>
</html>