<x-app-layout>
    <x-slot name="title">Edit Ruangan</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.rooms.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-[#1565C0] hover:underline">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Ruangan
        </a>
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100 mt-2">Edit Ruangan — {{ $room->kode_ruangan }}</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <livewire:room-form :room-id="$room->id" />
    </div>
</x-app-layout>
