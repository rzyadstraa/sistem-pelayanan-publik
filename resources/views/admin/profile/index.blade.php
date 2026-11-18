<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <div class="p-6 sm:p-10 bg-gray-50">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Profil Petugas</h1>
            <p class="text-gray-600">Kelola profil dan lihat statistik kinerja Anda</p>
        </div>

        {{-- Statistik Dashboard (grid, selalu sejajar) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            {{-- Card 1 --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="bg-blue-50 text-blue-600 rounded-lg w-12 h-12 flex items-center justify-center">
                        <x-heroicon-o-check-circle class="w-6 h-6"/>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Diselesaikan</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['totalProcessed'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="bg-green-50 text-green-600 rounded-lg w-12 h-12 flex items-center justify-center">
                        <x-heroicon-o-calendar class="w-6 h-6"/>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Selesai Bulan Ini</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['completedThisMonth'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <div class="bg-yellow-50 text-yellow-600 rounded-lg w-12 h-12 flex items-center justify-center">
                        <x-heroicon-o-clock class="w-6 h-6"/>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Rata-rata Proses</p>
                        <p class="text-2xl font-semibold text-gray-900">
                            {{ number_format($stats['avgProcessingTime'], 1) }}
                        </p>
                        <p class="text-xs text-gray-500">hari</p>
                    </div>
                </div>
            </div>
        </div>



        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                <p class="font-medium">Terjadi kesalahan.</p>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Form Profil --}}
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Profil</h2>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Username <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="username"
                            value="{{ old('username', $user->username) }}"
                            required
                            class="form-input w-full"
                            placeholder="Username untuk login"
                        >
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ubah Password</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Kosongkan jika tidak ingin mengubah password
                        </p>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Password Saat Ini
                                </label>
                                <input
                                    type="password"
                                    name="current_password"
                                    class="form-input w-full"
                                    placeholder="Password lama"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Password Baru
                                </label>
                                <input
                                    type="password"
                                    name="new_password"
                                    class="form-input w-full"
                                    placeholder="Password baru"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Konfirmasi Password Baru
                                </label>
                                <input
                                    type="password"
                                    name="new_password_confirmation"
                                    class="form-input w-full"
                                    placeholder="Ulangi password baru"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-3 rounded-lg font-medium"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

                {{-- Info Akun --}}
                <div class="px-6 py-4 border-t border-gray-200">
                    <h3 class="text-sm font-medium text-gray-900 mb-3">Informasi Akun</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">ID Petugas:</span>
                            <span class="text-gray-900">#{{ $user->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Role:</span>
                            <span class="text-gray-900">Administrator</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full text-green-600 bg-green-50">
                                Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h2>
                </div>

                <div class="p-6">
                    @if ($recentActivities->isEmpty())
                        <div class="text-center py-8">
                            <div class="w-16 h-16 mx-auto mb-4 text-gray-300">
                                <span class="text-4xl">📋</span>
                            </div>
                            <p class="text-lg font-medium text-gray-900 mb-2">Belum ada aktivitas</p>
                            <p class="text-gray-600">Aktivitas Anda akan muncul di sini</p>
                        </div>
                    @else
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            @foreach ($recentActivities as $activity)
                                @php
                                    $color = match($activity->to_status) {
                                        'DIPROSES' => 'text-blue-600',
                                        'SELESAI'  => 'text-green-600',
                                        'DITOLAK'  => 'text-red-600',
                                        default    => 'text-gray-600',
                                    };

                                    $actionText = match(true) {
                                        $activity->from_status === 'MENUNGGU_VERIFIKASI' && $activity->to_status === 'DIPROSES' => 'Menyetujui permohonan',
                                        $activity->from_status === 'MENUNGGU_VERIFIKASI' && $activity->to_status === 'DITOLAK'   => 'Menolak permohonan',
                                        $activity->from_status === 'DIPROSES' && $activity->to_status === 'SELESAI'              => 'Menyelesaikan permohonan',
                                        default => "{$activity->from_status} → {$activity->to_status}",
                                    };
                                @endphp

                                <div class="border-l-4 border-[#1565C0] pl-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium text-sm {{ $color }}">
                                                {{ $actionText }}
                                            </p>
                                            <p class="text-gray-700 text-sm">
                                                {{ $activity->application->user->profile->nama ?? 'Warga' }}
                                                — {{ $activity->application->service->nama ?? 'Layanan' }}
                                            </p>
                                            @if ($activity->catatan)
                                                <p class="text-gray-600 text-xs mt-1">
                                                    {{ $activity->catatan }}
                                                </p>
                                            @endif
                                        </div>
                                        <span class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($activity->tanggal)->isoFormat('D MMM YYYY') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
