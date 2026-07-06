<x-app-layout>
    <x-slot name="title">Log Perubahan</x-slot>

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Log Perubahan</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Riwayat seluruh aktivitas CRUD yang dilakukan admin</p>
    </div>

    <livewire:change-log-table />
</x-app-layout>
