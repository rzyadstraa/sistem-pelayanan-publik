<header class="bg-[#1565C0] text-white shadow-lg">
    <div class="px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center p-1">
                    <x-application-logo class="w-10 h-10" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold">GEBOG SIPP</h1>
                    <p class="text-sm opacity-90">Sistem Informasi Pelayanan Publik Kecamatan Gebog</p>
                </div>
            </div>

            @auth
            <div class="flex items-center space-x-4">
                <div class="text-right leading-tight">
                    {{-- Nama atau "Admin" --}}
                    <p class="font-medium">
                        {{ auth()->user()->role === 'ADMIN'
                            ? 'Admin'
                            : (auth()->user()->profile->nama ?? 'Warga') }}
                    </p>
                    {{-- Role ditampilkan di bawah --}}
                    <p class="text-sm opacity-75">
                        {{ auth()->user()->role === 'ADMIN' ? 'Admin' : 'Warga' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded transition-colors">
                        Logout
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </div>
</header>
