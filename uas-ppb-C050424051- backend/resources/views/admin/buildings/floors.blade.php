<x-app-layout>
    <x-slot name="title">Lantai — {{ $building->nama }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.buildings.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-[#1565C0] hover:underline">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Gedung
        </a>
        <div class="flex items-center gap-3 mt-2">
            <div>
                <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $building->kode }} — {{ $building->nama }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $building->jumlah_lantai }} lantai &bull; {{ $building->deskripsi }}</p>
            </div>
        </div>
    </div>

    @if ($floors->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 p-12 text-center text-gray-400 dark:text-gray-500">
            Belum ada data lantai untuk gedung ini.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($floors as $floor)
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm p-4">
                    <livewire:floor-map-uploader :floor-id="$floor->id" :key="'floor-' . $floor->id" />
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
