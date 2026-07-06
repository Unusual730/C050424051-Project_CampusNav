<div>
    {{-- Filters --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-4">
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kode atau nama ruangan..."
                       class="w-full px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
            </div>
            <select wire:model.live="gedung"
                    class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                <option value="">Semua Gedung</option>
                @foreach ($buildings as $b)
                    <option value="{{ $b->kode }}">{{ $b->kode }} - {{ $b->nama }}</option>
                @endforeach
            </select>
            <select wire:model.live="tipe"
                    class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                <option value="">Semua Tipe</option>
                @foreach (['kelas','laboratorium','kantor','aula','toilet','mushola'] as $t)
                    <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                @endforeach
            </select>
            <select wire:model.live="status"
                    class="px-3 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                <option value="">Semua Status</option>
                <option value="tersedia">Tersedia</option>
                <option value="digunakan">Digunakan</option>
                <option value="pemeliharaan">Pemeliharaan</option>
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Kode</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Nama</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Gedung</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Lantai</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Tipe</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Kapasitas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Status</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse ($rooms as $room)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-4 py-3 font-mono font-semibold text-[#1565C0]">{{ $room->kode_ruangan }}</td>
                        <td class="px-4 py-3 text-gray-800 dark:text-gray-200 max-w-[160px] truncate">{{ $room->nama }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $room->floor?->building?->kode ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $room->floor?->label ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 capitalize">{{ $room->tipe }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $room->kapasitas }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $room->status === 'tersedia'     ? 'bg-green-100 dark:bg-green-900/40 text-green-700'
                                  : ($room->status === 'digunakan'  ? 'bg-red-100 dark:bg-red-900/40 text-red-700'
                                  : 'bg-orange-100 dark:bg-orange-900/40 text-orange-700') }}">
                                {{ ucfirst($room->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                {{-- Quick status change --}}
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open"
                                            class="p-1.5 text-gray-400 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/30 rounded-lg transition-colors"
                                            title="Ubah Status">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                        </svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false"
                                         class="absolute right-0 z-10 mt-1 w-36 bg-white dark:bg-gray-700 rounded-lg shadow-lg border border-gray-100 dark:border-gray-600 py-1">
                                        <button wire:click="updateStatus({{ $room->id }}, 'tersedia')" @click="open=false"
                                                class="w-full text-left px-3 py-1.5 text-xs hover:bg-green-50 dark:hover:bg-green-900/30 text-green-700 dark:text-green-400">✓ Tersedia</button>
                                        <button wire:click="updateStatus({{ $room->id }}, 'digunakan')" @click="open=false"
                                                class="w-full text-left px-3 py-1.5 text-xs hover:bg-red-50 dark:hover:bg-red-900/30 text-red-700 dark:text-red-400">● Digunakan</button>
                                        <button wire:click="updateStatus({{ $room->id }}, 'pemeliharaan')" @click="open=false"
                                                class="w-full text-left px-3 py-1.5 text-xs hover:bg-orange-50 dark:hover:bg-orange-900/30 text-orange-700 dark:text-orange-400">⚠ Pemeliharaan</button>
                                    </div>
                                </div>

                                {{-- Edit --}}
                                <a href="{{ route('admin.rooms.edit', $room->id) }}"
                                   class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>

                                {{-- Delete --}}
                                <button wire:click="confirmDelete({{ $room->id }})"
                                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-gray-400 dark:text-gray-500">
                            Tidak ada ruangan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($rooms->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    @if ($confirmDeleteId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 w-full max-w-sm mx-4 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-red-100 dark:bg-red-900/40 rounded-full p-2">
                        <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100">Konfirmasi Hapus</h3>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">Apakah kamu yakin ingin menghapus ruangan ini? Semua data fasilitas dan jadwal terkait akan ikut terhapus.</p>
                <div class="flex gap-3">
                    <button wire:click="cancelDelete"
                            class="flex-1 px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        Batal
                    </button>
                    <button wire:click="deleteRoom"
                            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition-colors">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
