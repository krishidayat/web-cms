<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - {{ $station?->name ?? "KBRBaik" }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-sky-400 via-sky-500 to-sky-700 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <img src="{{ asset("images/kbrbaik-logo.png") }}" alt="KBRBaik" class="h-14 mx-auto">
            <h1 class="text-2xl font-bold text-white mt-4">Lengkapi Data Diri</h1>
            <p class="text-sky-200 text-sm mt-1">Satu langkah lagi untuk bergabung</p>
        </div>

        @if (session("error"))
        <div class="bg-red-500/10 border border-red-400/30 text-red-200 px-4 py-3 rounded-lg text-sm mb-4">{{ session("error") }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form method="POST" action="{{ route("kredensi.register.submit") }}">
                @csrf
                <input type="hidden" name="phone" value="{{ $phone ?? request("phone") }}">

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none" placeholder="Nama lengkap" value="{{ old("name") }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email (opsional)</label>
                        <input type="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none" placeholder="email@contoh.com" value="{{ old("email") }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor Handphone</label>
                        <input type="tel" name="phone_display" disabled class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 text-gray-500" value="{{ $phone ?? request("phone") }}">
                    </div>
                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white py-3 rounded-xl font-semibold text-sm transition">Daftar & Masuk</button>
                </div>
            </form>
            <p class="text-center text-xs text-gray-400 mt-6">
                <a href="{{ route("kredensi") }}" class="text-sky-600 hover:underline">Kembali ke login</a>
            </p>
        </div>
    </div>
</body>
</html>