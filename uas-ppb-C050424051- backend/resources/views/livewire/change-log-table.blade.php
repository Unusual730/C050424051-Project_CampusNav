<div>
    {{-- Filters --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari admin / tabel..."
               class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm flex-1 min-w-[200px] bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">

        <select wire:model.live="aksi"
                class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
            <option value="">Semua Aksi</option>
            <option value="tambah">Tambah</option>
            <option value="ubah">Ubah</option>
            <option value="hapus">Hapus</option>
        </select>

        <select wire:model.live="tabel"
                class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
            <option value="">Semua Tabel</option>
            @foreach ($tables as $t)
                <option value="{{ $t }}">{{ $t }}</option>
            @endforeach
        </select>

        <input wire:model.live="dateFrom" type="date"
               class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
        <input wire:model.live="dateTo" type="date"
               class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Admin</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Tabel</th>
                    <th class="px-4 py-3">ID Record</th>
                    <th class="px-4 py-3">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse ($logs as $log)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors align-top">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-500 dark:text-gray-400 text-xs">
                            {{ $log->created_at->format('d M Y') }}<br>
                            <span class="text-gray-400 dark:text-gray-500">{{ $log->created_at->format('H:i:s') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800 dark:text-gray-200">{{ $log->admin->username ?? '-' }}</p>
                            @if ($log->admin && $log->admin->nama)
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $log->admin->nama }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $aksiClass = match($log->aksi) {
                                    'tambah' => 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400',
                                    'ubah'   => 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-400',
                                    'hapus'  => 'bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400',
                                    default  => 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300',
                                };
                            @endphp
                            <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full capitalize {{ $aksiClass }}">
                                {{ $log->aksi }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 font-mono text-xs">{{ $log->tabel }}</td>
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs">{{ $log->record_id }}</td>
                        <td class="px-4 py-3" x-data="{ open: false }">
                            <button @click="open = !open"
                                    class="text-xs text-[#1565C0] hover:underline">
                                <span x-text="open ? 'Sembunyikan' : 'Lihat Detail'"></span>
                            </button>
                            <div x-show="open" x-cloak class="mt-2 space-y-2">
                                @if ($log->data_lama)
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Data Lama:</p>
                                        <pre class="text-xs bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-300 rounded-lg p-2 overflow-auto max-w-xs max-h-32">{{ json_encode($log->data_lama, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                @endif
                                @if ($log->data_baru)
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Data Baru:</p>
                                        <pre class="text-xs bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 rounded-lg p-2 overflow-auto max-w-xs max-h-32">{{ json_encode($log->data_baru, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-400 dark:text-gray-500">Belum ada data log perubahan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($logs->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
