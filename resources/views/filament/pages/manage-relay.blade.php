<x-filament-panels::page>
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($this->getRelayStatus() as $station)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $station['name'] }}
                        </h3>
                        <span class="inline-flex items-center gap-1 text-sm">
                            @if($station['running'])
                                <span class="w-2 h-2 bg-green-500 rounded-full inline-block animate-pulse"></span>
                                <span class="text-green-600 font-medium">LIVE</span>
                            @else
                                <span class="w-2 h-2 bg-gray-400 rounded-full inline-block"></span>
                                <span class="text-gray-500">Off</span>
                            @endif
                        </span>
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                        <p>Mount: <code class="text-xs bg-gray-100 dark:bg-gray-700 px-1.5 py-0.5 rounded">/{{ $station['slug'] }}</code></p>
                        @if($station['pid'])
                            <p>PID: <code class="text-xs">{{ $station['pid'] }}</code></p>
                        @endif
                    </div>
                    <div class="mt-3">
                        <audio controls class="w-full h-8" preload="none">
                            <source src="http://{{ request()->getHost() }}:8000/{{ $station['slug'] }}" type="audio/mpeg">
                        </audio>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Informasi</h3>
            <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1 list-disc list-inside">
                <li>Relay menyiarkan dari <strong>Zeno FM</strong> ke 3 mountpoint Icecast</li>
                <li>Kalau relay mati, otomatis <strong>Liquidsoap</strong> ambil alih dengan playlist dari database</li>
                <li>Tombol <strong>Start</strong> untuk mulai relay, <strong>Stop</strong> untuk matikan</li>
            </ul>
        </div>
    </div>
</x-filament-panels::page>
