<x-app-layout>
    <div x-data="{ detailModal: false, rejectModal: false, selectedApp: {} }" class="p-6 bg-gray-50">
        {{-- Header Halaman --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-600 mt-1">Selamat datang, {{ Auth::user()->username }} - Kelola pelayanan publik Kecamatan Gebog</p>
        </div>

        {{-- Kartu Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
            {{-- Total Permohonan --}}
            <div class="bg-white p-5 rounded-lg shadow flex items-center">
                <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
                    <x-heroicon-o-document-duplicate class="h-6 w-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Permohonan</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['totalPermohonan'] }}</p>
                </div>
            </div>
            
            {{-- Menunggu Verifikasi --}}
            <div class="bg-white p-5 rounded-lg shadow flex items-center">
                <div class="bg-yellow-100 text-yellow-600 p-3 rounded-full">
                    <x-heroicon-o-clock class="h-6 w-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['menungguVerifikasi'] }}</p>
                </div>
            </div>

            {{-- Diproses --}}
            <div class="bg-white p-5 rounded-lg shadow flex items-center">
                <div class="bg-indigo-100 text-indigo-600 p-3 rounded-full">
                    <x-heroicon-o-cog class="h-6 w-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Diproses</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['diproses'] }}</p>
                </div>
            </div>

            {{-- Selesai --}}
            <div class="bg-white p-5 rounded-lg shadow flex items-center">
                <div class="bg-green-100 text-green-600 p-3 rounded-full">
                    <x-heroicon-o-check-circle class="h-6 w-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Selesai</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['selesai'] }}</p>
                </div>
            </div>

            {{-- Ditolak --}}
            <div class="bg-white p-5 rounded-lg shadow flex items-center">
                <div class="bg-red-100 text-red-600 p-3 rounded-full">
                    <x-heroicon-o-x-circle class="h-6 w-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Ditolak</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['ditolak'] }}</p>
                </div>
            </div>
        </div>

        {{-- Tabel Permohonan Terbaru --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4">
                <h2 class="text-xl font-bold text-gray-800">Permohonan Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#1565C0] text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Nama Warga</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Jenis Layanan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold uppercase">NIK</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($recentApplications as $app)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ \Carbon\Carbon::parse($app->tanggal)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">{{ $app->user->profile->nama ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $app->service->nama ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$app->status" />
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $app->user->profile->nik ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada permohonan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
