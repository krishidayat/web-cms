<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Undangan Bergabung</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-sky-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-xl shadow-lg border border-sky-100 overflow-hidden">
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 text-white px-6 py-6 text-center">
            <h1 class="text-xl font-bold">Undangan Bergabung</h1>
            <p class="text-amber-100 text-sm mt-1">{{ $invitation->community->name }}</p>
        </div>
        <div class="p-6 space-y-4">
            <p class="text-gray-600 text-sm">Anda diundang oleh <strong>{{ $invitation->inviter->name }}</strong> untuk bergabung:</p>
            <div class="bg-sky-50 rounded-lg p-4 text-sm space-y-1">
                <p><span class="font-semibold">Komunitas:</span> {{ $invitation->community->name }}</p>
                @if($invitation->studio)<p><span class="font-semibold">Studio:</span> {{ $invitation->studio->name }}</p>@endif
                <p><span class="font-semibold">Peran:</span> {{ ucfirst($invitation->role) }}</p>
                @if($invitation->message)<p class="text-gray-500 italic mt-2">"{{ $invitation->message }}"</p>@endif
            </div>
            <form method="POST" action="{{ route('kredensi.undangan.proses', $invitation->token) }}">
                @csrf
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white py-3 rounded-lg font-semibold text-sm transition">Terima Undangan</button>
            </form>
            <p class="text-xs text-gray-400 text-center">Undangan berlaku 7 hari</p>
        </div>
    </div>
</body>
</html>
