<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Login GEBOG SIPP</h2>
        <p class="text-gray-600 mt-1">Masuk ke sistem pelayanan publik</p>
    </div>

    {{-- Status notifikasi session --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Form login --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Username --}}
        <div>
            <x-input-label for="username" :value="__('Username atau NIK')" />
            <x-text-input
                id="username"
                class="block mt-1 w-full"
                type="text"
                name="username"
                :value="old('username')"
                required
                autofocus
                placeholder="Masukkan username atau NIK"
            />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Tombol login --}}
        <div>
            <button
                type="submit"
                class="w-full justify-center inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
            >
                Login
            </button>
        </div>
    </form>

    {{-- Link daftar --}}
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Belum punya akun?
            <a
                class="underline text-blue-600 hover:text-blue-800"
                href="{{ route('register') }}"
            >
                Daftar di sini
            </a>
        </p>
    </div>

    {{-- Footer --}}
    <div class="mt-8 pt-4 border-t text-center text-sm text-gray-500">
        <p>Melayani Masyarakat dengan Hati, Cepat, dan Tepat</p>
        <p>© 2025 Kecamatan Gebog, Kabupaten Kudus</p>
    </div>
</x-guest-layout>
