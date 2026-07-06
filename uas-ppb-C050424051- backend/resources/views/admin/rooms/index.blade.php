<x-app-layout>
    <x-slot name="title">Kelola Ruangan</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Daftar Ruangan</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Kelola semua ruangan kampus</p>
        </div>
        <a href="{{ route('admin.rooms.create') }}"
           class="inline-flex items-center gap-2 bg-[#1565C0] hover:bg-[#0D47A1] text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Ruangan
        </a>
    </div>

    <livewire:room-table />
</x-app-layout>
