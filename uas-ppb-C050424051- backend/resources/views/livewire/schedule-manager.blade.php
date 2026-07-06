<div>
    {{-- Filter bar --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari kegiatan / pengguna / ruangan..."
               class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm flex-1 min-w-[200px] bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">

        <select wire:model.live="hari"
                class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
            <option value="">Semua Hari</option>
            @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $h)
                <option value="{{ $h }}">{{ ucfirst($h) }}</option>
            @endforeach
        </select>

        <select wire:model.live="tipeFilter"
                class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
            <option value="">Semua Tipe</option>
            <option value="rutin">Rutin</option>
            <option value="sekali">Sekali</option>
        </select>

        <select wire:model.live="gedung"
                class="border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
            <option value="">Semua Gedung</option>
            @foreach ($buildings as $b)
                <option value="{{ $b->id }}">{{ $b->kode }} — {{ $b->nama }}</option>
            @endforeach
        </select>

        <button wire:click="openCreate"
                class="bg-[#1565C0] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-[#0D47A1] transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Jadwal
        </button>
    </div>

    {{-- Inline form --}}
    @if ($showForm)
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-xl p-5 mb-5">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">{{ $editId ? 'Edit Jadwal' : 'Tambah Jadwal Baru' }}</h3>
            <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Ruangan <span class="text-red-500">*</span></label>
                    <select wire:model="room_id"
                            class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->kode_ruangan }} — {{ $room->nama_ruangan }}</option>
                        @endforeach
                    </select>
                    @error('room_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Nama Kegiatan <span class="text-red-500">*</span></label>
                    <input wire:model="nama_kegiatan" type="text" placeholder="Kuliah Pemrograman Perangkat Bergerak"
                           class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                    @error('nama_kegiatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Nama Pengguna / Dosen</label>
                    <input wire:model="nama_pengguna" type="text" placeholder="Opsional"
                           class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                    @error('nama_pengguna') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tipe <span class="text-red-500">*</span></label>
                    <select wire:model.live="tipe"
                            class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                        <option value="rutin">Rutin (tiap minggu)</option>
                        <option value="sekali">Sekali (tanggal tertentu)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Hari <span class="text-red-500">*</span></label>
                    <select wire:model="hari_form"
                            class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                        <option value="">-- Pilih Hari --</option>
                        @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $h)
                            <option value="{{ $h }}">{{ ucfirst($h) }}</option>
                        @endforeach
                    </select>
                    @error('hari_form') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                @if ($tipe === 'sekali')
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tanggal <span class="text-red-500">*</span></label>
                        <input wire:model="tanggal" type="date"
                               class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                        @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
                    <input wire:model="jam_mulai" type="time"
                           class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                    @error('jam_mulai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Jam Selesai <span class="text-red-500">*</span></label>
                    <input wire:model="jam_selesai" type="time"
                           class="w-full border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]/30">
                    @error('jam_selesai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2 flex gap-3 justify-end">
                    <button type="button" wire:click="$set('showForm', false)"
                            class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-600 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-[#1565C0] text-white text-sm font-semibold hover:bg-[#0D47A1] transition-colors">
                        <span wire:loading wire:target="save">Menyimpan...</span>
                        <span wire:loading.remove wire:target="save">{{ $editId ? 'Perbarui' : 'Simpan' }}</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                    <th class="px-4 py-3">Kegiatan</th>
                    <th class="px-4 py-3">Ruangan</th>
                    <th class="px-4 py-3">Hari / Tanggal</th>
                    <th class="px-4 py-3">Jam</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse ($schedules as $schedule)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-200">
                            {{ $schedule->nama_kegiatan }}
                            @if ($schedule->nama_pengguna)
                                <p class="text-xs text-gray-400 dark:text-gray-500 font-normal">{{ $schedule->nama_pengguna }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-800 dark:text-gray-200">{{ $schedule->room->kode_ruangan ?? '-' }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500">{{ $schedule->room->floor->building->kode ?? '' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block bg-blue-50 dark:bg-blue-900/30 text-[#1565C0] dark:text-blue-300 text-xs font-semibold px-2 py-0.5 rounded-full capitalize">
                                {{ $schedule->hari }}
                            </span>
                            @if ($schedule->tanggal)
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $schedule->tanggal->format('d M Y') }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                            {{ substr($schedule->jam_mulai, 0, 5) }} – {{ substr($schedule->jam_selesai, 0, 5) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full
                                {{ $schedule->tipe === 'rutin' ? 'bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400' : 'bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-400' }}">
                                {{ ucfirst($schedule->tipe) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="openEdit({{ $schedule->id }})"
                                        class="text-gray-400 hover:text-[#1565C0] transition-colors p-1.5 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="confirmDelete({{ $schedule->id }})"
                                        class="text-gray-400 hover:text-red-500 transition-colors p-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/30">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-400 dark:text-gray-500">Belum ada data jadwal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($schedules->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>

    {{-- Delete confirmation modal --}}
    @if ($confirmDeleteId)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 w-full max-w-sm mx-4 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-red-100 dark:bg-red-900/40 rounded-full p-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 dark:text-gray-100">Hapus Jadwal</h3>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-5">Jadwal ini akan dihapus permanen. Lanjutkan?</p>
                <div class="flex gap-3 justify-end">
                    <button wire:click="$set('confirmDeleteId', null)"
                            class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-600 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        Batal
                    </button>
                    <button wire:click="deleteSchedule"
                            class="px-4 py-2 rounded-lg bg-red-500 text-white text-sm font-semibold hover:bg-red-600 transition-colors">
                        <span wire:loading wire:target="deleteSchedule">Menghapus...</span>
                        <span wire:loading.remove wire:target="deleteSchedule">Ya, Hapus</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
