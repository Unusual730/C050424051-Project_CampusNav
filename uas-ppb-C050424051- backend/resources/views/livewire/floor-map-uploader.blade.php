<div class="border border-gray-100 dark:border-gray-700 rounded-xl p-4">
    <div class="flex items-center gap-2 mb-3">
        <h4 class="font-semibold text-gray-700 dark:text-gray-300 text-sm">{{ $floor->label }}</h4>
        <span class="text-xs text-gray-400 dark:text-gray-500">Lantai {{ $floor->nomor_lantai }}</span>
    </div>

    {{-- Preview Denah --}}
    @if ($floor->denah_svg)
        <div class="mb-3 border border-gray-100 dark:border-gray-700 rounded-lg overflow-hidden bg-gray-50 dark:bg-gray-900/50 flex items-center justify-center"
             style="height: 180px">
            <div style="transform: scale(0.3); transform-origin: top left; width: 333%; height: 333%">
                {!! $floor->denah_svg !!}
            </div>
        </div>
        <p class="text-xs text-green-600 mb-3 flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            SVG tersimpan
        </p>
    @elseif ($floor->denah_image)
        <div class="mb-3 border border-gray-100 dark:border-gray-700 rounded-lg overflow-hidden" style="height: 180px">
            <img src="{{ asset('storage/' . $floor->denah_image) }}" alt="Denah" class="w-full h-full object-contain">
        </div>
    @else
        <div class="mb-3 border-2 border-dashed border-gray-200 dark:border-gray-600 rounded-lg flex items-center justify-center text-gray-400 dark:text-gray-500 text-sm"
             style="height: 120px">
            Belum ada denah
        </div>
    @endif

    {{-- Upload Form --}}
    <form wire:submit="upload">
        <div x-data="{ isDragging: false }"
             @dragover.prevent="isDragging = true"
             @dragleave.prevent="isDragging = false"
             @drop.prevent="isDragging = false; $wire.set('denahFile', $event.dataTransfer.files[0])"
             :class="isDragging ? 'border-[#1565C0] bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-600'"
             class="border-2 border-dashed rounded-lg p-4 text-center transition-colors mb-3">
            <input type="file" wire:model="denahFile" accept=".svg,.png,.jpg,.jpeg"
                   class="hidden" id="denah-{{ $floorId }}">
            <label for="denah-{{ $floorId }}" class="cursor-pointer">
                @if ($denahFile)
                    <p class="text-sm text-[#1565C0] font-medium">{{ $denahFile->getClientOriginalName() }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Siap diupload</p>
                @else
                    <svg class="w-6 h-6 text-gray-400 dark:text-gray-500 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Klik atau drag SVG/PNG</p>
                @endif
            </label>
        </div>

        @error('denahFile') <p class="text-red-500 text-xs mb-2">{{ $message }}</p> @enderror

        <button type="submit" {{ !$denahFile ? 'disabled' : '' }}
                class="w-full py-2 text-sm font-semibold rounded-lg transition-colors
                       {{ $denahFile ? 'bg-[#1565C0] text-white hover:bg-[#0D47A1]' : 'bg-gray-100 dark:bg-gray-700 text-gray-400 dark:text-gray-500 cursor-not-allowed' }}">
            <span wire:loading wire:target="upload">Mengupload...</span>
            <span wire:loading.remove wire:target="upload">Upload Denah</span>
        </button>
    </form>
</div>
