<x-guest-layout>
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-[#1565C0] rounded-2xl shadow-lg mb-4">
                <svg class="w-9 h-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">CampusNav Admin</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Masuk ke panel administrasi kampus</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-8 border border-transparent dark:border-gray-700">
            @if ($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-400 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required autofocus
                           class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0] focus:border-transparent text-sm"
                           placeholder="Masukkan username">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#1565C0] focus:border-transparent text-sm"
                           placeholder="Masukkan password">
                </div>

                <div class="mb-6 flex items-center">
                    <input id="remember" type="checkbox" name="remember"
                           class="w-4 h-4 text-[#1565C0] border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700">
                    <label for="remember" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Ingat saya</label>
                </div>

                <button type="submit"
                        class="w-full bg-[#1565C0] hover:bg-[#0D47A1] text-white font-semibold py-3 px-4 rounded-xl transition-colors text-sm">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-400 dark:text-gray-600 mt-6">
            CampusNav — POLIBAN Banjarmasin &copy; {{ date('Y') }}
        </p>
    </div>
</x-guest-layout>
