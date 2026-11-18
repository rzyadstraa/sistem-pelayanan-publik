<x-app-layout>
    <div class="w-full bg-gray-50 px-6 py-10">
        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Warga</h1>
            <p class="text-gray-600 mt-1">
                Selamat datang, {{ Auth::user()->profile->nama ?? Auth::user()->username }}
            </p>
        </div>

        {{-- Kartu Statistik - 4 kotak full lebar --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 w-full">
            {{-- Total Permohonan --}}
            <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="bg-blue-100 text-blue-600 p-4 rounded-full">
                        <x-heroicon-o-document-duplicate class="h-7 w-7"/>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Permohonan</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['totalPermohonan'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Menunggu Verifikasi --}}
            <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="bg-yellow-100 text-yellow-600 p-4 rounded-full">
                        <x-heroicon-o-clock class="h-7 w-7"/>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['menungguVerifikasi'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Diproses --}}
            <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="bg-indigo-100 text-indigo-600 p-4 rounded-full">
                        <x-heroicon-o-cog-6-tooth class="h-7 w-7"/>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Diproses</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['diproses'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Selesai --}}
            <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between w-full">
                <div class="flex items-center">
                    <div class="bg-green-100 text-green-600 p-4 rounded-full">
                        <x-heroicon-o-check-circle class="h-7 w-7"/>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Selesai</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['selesai'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Permohonan Terbaru --}}
        <div class="bg-white rounded-lg shadow overflow-hidden w-full">
            <div class="px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Permohonan Terbaru Anda</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#1565C0] text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Jenis Layanan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">SLA</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($recentApplications as $app)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{ \Carbon\Carbon::parse($app->tanggal)->isoFormat('D MMM YYYY') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{ $app->service->nama }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <x-status-badge :status="$app->status" />
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{ $app->service->sla_hari }} hari
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    Anda belum mengajukan permohonan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
