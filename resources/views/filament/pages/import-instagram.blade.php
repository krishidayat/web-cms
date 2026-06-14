<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Import Postingan Instagram</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                Tempel URL postingan Instagram dari akun <strong>@pgiwjabar</strong> untuk diimport ke halaman Media.
            </p>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">URL Instagram</label>
                    <div class="flex gap-2">
                        <input type="url" 
                               wire:model="url" 
                               placeholder="https://www.instagram.com/p/..."
                               class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm px-3 py-2">
                        <button wire:click="fetchPost" 
                                class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-medium hover:bg-primary-700 transition whitespace-nowrap">
                            Ambil Data
                        </button>
                    </div>
                    @error('url') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        @if ($preview)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Preview</h3>
                <button wire:click="clear" class="text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">Batal</button>
            </div>
            <div class="flex flex-col md:flex-row gap-6">
                @if ($preview['thumbnail_url'])
                <div class="w-full md:w-64 flex-shrink-0">
                    <img src="{{ $preview['thumbnail_url'] }}" alt="Preview" 
                         class="w-full rounded-lg shadow-sm"
                         onerror="this.parentElement.innerHTML='<div class=w-full aspect-square bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-400 text-sm>Gagal load gambar</div>'">
                </div>
                @endif
                <div class="flex-1 space-y-3">
                    <div>
                        <span class="text-xs font-semibold text-primary-600 bg-primary-50 dark:bg-primary-900/30 px-2 py-1 rounded">Instagram</span>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $preview['title'] ?: '(tanpa judul)' }}</h4>
                    @if ($preview['caption'])
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ Str::limit($preview['caption'], 300) }}</p>
                    @endif
                    @if ($preview['author_name'])
                    <p class="text-xs text-gray-400">Oleh: {{ $preview['author_name'] }}</p>
                    @endif
                    <div class="pt-2">
                        <button wire:click="import"
                                class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-medium hover:bg-primary-700 transition">
                            Import ke Media
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if ($imported)
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-6 text-center">
            <div class="text-4xl mb-2">✅</div>
            <h3 class="text-lg font-semibold text-green-800 dark:text-green-200">Berhasil Diimport!</h3>
            <p class="text-sm text-green-600 dark:text-green-400 mt-1">Postingan sudah tampil di halaman Media.</p>
            <div class="mt-4 flex justify-center gap-3">
                <a href="{{ url('/media') }}" target="_blank" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition">
                    Lihat Media
                </a>
                <button wire:click="clear"
                        class="inline-flex items-center px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                    Import Lagi
                </button>
            </div>
        </div>
        @endif
    </div>
</x-filament-panels::page>
