<div>
    <form wire:submit="save" class="space-y-6">

        {{-- Baris 1: Kode & Nama --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Kode Ruangan <span class="text-red-500">*</span></label>
                <input wire:model="kode_ruangan" type="text" placeholder="Contoh: GDA-101"
                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                @error('kode_ruangan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Ruangan <span class="text-red-500">*</span></label>
                <input wire:model="nama" type="text" placeholder="Contoh: Ruang Kelas A"
                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Baris 2: Gedung & Lantai --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Gedung <span class="text-red-500">*</span></label>
                <select wire:model.live="building_id"
                        class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                    <option value="0">-- Pilih Gedung --</option>
                    @foreach ($buildings as $b)
                        <option value="{{ $b->id }}">{{ $b->kode }} – {{ $b->nama }}</option>
                    @endforeach
                </select>
                @error('building_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Lantai <span class="text-red-500">*</span></label>
                <select wire:model="floor_id"
                        class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]"
                        {{ $floors->isEmpty() ? 'disabled' : '' }}>
                    <option value="0">-- Pilih Lantai --</option>
                    @foreach ($floors as $f)
                        <option value="{{ $f->id }}">{{ $f->label }}</option>
                    @endforeach
                </select>
                @error('floor_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Baris 3: Tipe, Kapasitas, Status --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Tipe <span class="text-red-500">*</span></label>
                <select wire:model="tipe"
                        class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                    @foreach (['kelas','laboratorium','kantor','aula','toilet','mushola'] as $t)
                        <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Kapasitas (orang) <span class="text-red-500">*</span></label>
                <input wire:model="kapasitas" type="number" min="0" placeholder="40"
                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Status</label>
                <select wire:model="status"
                        class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                    <option value="tersedia">Tersedia</option>
                    <option value="digunakan">Digunakan</option>
                    <option value="pemeliharaan">Pemeliharaan</option>
                </select>
            </div>
        </div>

        @if ($status !== 'tersedia')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alasan Status</label>
                <input wire:model="alasan_status" type="text" placeholder="Misal: Sedang direnovasi"
                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Posisi X (pada denah)</label>
                <input wire:model="posisi_x" type="number" step="0.01" placeholder="0"
                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Posisi Y (pada denah)</label>
                <input wire:model="posisi_y" type="number" step="0.01" placeholder="0"
                       class="w-full px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
            </div>
        </div>

        {{-- Fasilitas --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fasilitas Ruangan</label>

            @if (count($fasilitas) > 0)
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach ($fasilitas as $i => $f)
                        <span class="inline-flex items-center gap-1 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs px-3 py-1 rounded-full">
                            {{ $f }}
                            <button type="button" wire:click="removeFasilitas({{ $i }})"
                                    class="text-blue-400 hover:text-red-500 ml-1">✕</button>
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="flex gap-2">
                <input wire:model="fasilitasBaru" wire:keydown.enter.prevent="addFasilitas"
                       type="text" placeholder="Tambah fasilitas (Enter untuk simpan)"
                       class="flex-1 px-3 py-2.5 border border-gray-200 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0]">
                <button type="button" wire:click="addFasilitas"
                        class="px-4 py-2.5 bg-blue-50 dark:bg-blue-900/30 text-[#1565C0] dark:text-blue-300 rounded-xl text-sm font-semibold hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-colors">
                    + Tambah
                </button>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
            <button type="submit"
                    class="px-6 py-2.5 bg-[#1565C0] hover:bg-[#0D47A1] text-white rounded-xl text-sm font-semibold transition-colors">
                <span wire:loading wire:target="save" class="mr-1">
                    <svg class="inline w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </span>
                {{ $roomId ? 'Simpan Perubahan' : 'Tambah Ruangan' }}
            </button>
            <a href="{{ route('admin.rooms.index') }}"
               class="px-6 py-2.5 border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 rounded-xl text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
