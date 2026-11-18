<x-app-layout>
    <div class="p-6 bg-gray-50">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Permohonan</h1>
            <p class="text-gray-600">Layanan: {{ $application->service->nama }}</p>
        </div>

        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6 space-y-6">
             <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b pb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Pengajuan</label>
                    <p class="text-gray-900">{{ \Carbon\Carbon::parse($application->tanggal)->isoFormat('D MMMM YYYY') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <p class="font-semibold text-lg">{{ str_replace('_', ' ', $application->status) }}</p>
                </div>
            </div>

            <div>
                <h4 class="font-medium text-gray-900 mb-3">Riwayat Status</h4>
                <div class="space-y-3">
                    @foreach ($application->statusHistory as $history)
                    <div class="border-l-4 border-[#1565C0] pl-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-medium text-sm">{{ str_replace('_', ' ', $history->to_status) }}</p>
                                <p class="text-gray-600 text-sm mt-1">{{ $history->catatan }}</p>
                            </div>
                            <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($history->tanggal)->isoFormat('D MMM YYYY, HH:mm') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-6 border-t flex justify-end">
                <a href="{{ route('warga.applications.index') }}" class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded">Kembali ke Riwayat</a>
            </div>
        </div>
    </div>
</x-app-layout>