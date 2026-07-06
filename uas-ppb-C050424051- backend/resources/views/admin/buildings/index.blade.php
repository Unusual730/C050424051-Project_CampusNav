<x-app-layout>
    <x-slot name="title">Gedung & Denah</x-slot>

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Daftar Gedung</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Klik gedung untuk mengelola lantai dan denah</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($buildings as $building)
            <a href="{{ route('admin.buildings.floors', $building->id) }}"
               class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md hover:border-blue-200 dark:hover:border-blue-600 transition-all p-5 block group">
                <div class="flex items-start gap-4">
                    <div class="bg-blue-50 dark:bg-blue-900/30 rounded-lg p-3 group-hover:bg-blue-100 dark:group-hover:bg-blue-900/50 transition-colors flex-shrink-0">
                        <svg class="w-7 h-7 text-[#1565C0]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-[#1565C0] text-lg leading-tight">{{ $building->kode }}</p>
                        <p class="text-gray-700 dark:text-gray-300 text-sm mt-0.5">{{ $building->nama }}</p>
                        <div class="mt-2 flex gap-3 text-xs text-gray-500 dark:text-gray-400">
                            <span>{{ $building->jumlah_lantai }} lantai</span>
                            <span>{{ $building->rooms_count ?? 0 }} ruangan</span>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-300 dark:text-gray-600 group-hover:text-[#1565C0] transition-colors mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                @if ($building->deskripsi)
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-3 line-clamp-2">{{ $building->deskripsi }}</p>
                @endif
            </a>
        @empty
            <div class="col-span-3 text-center py-16 text-gray-400 dark:text-gray-500">
                Belum ada data gedung.
            </div>
        @endforelse
    </div>
</x-app-layout>
