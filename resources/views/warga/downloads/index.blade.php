<x-app-layout>
    <div class="p-6 bg-gray-50">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-1">Download Hasil Layanan</h1>
            <p class="text-gray-600">Unduh dokumen hasil layanan yang telah selesai diproses</p>
        </div>

        {{-- Daftar dokumen siap diunduh --}}
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Dokumen Siap Diunduh</h2>
            </div>

            <div class="p-6 space-y-6">
                @forelse ($completedApplications as $app)
                    @php
                        $serviceName = $app->service->nama ?? 'Layanan';
                        $serviceCode = $app->service->kode ?? null;
                        // tanggal selesai: pakai $app->tanggal (atau created_at jika tidak ada)
                        $doneAt = \Carbon\Carbon::parse($app->tanggal ?? $app->created_at);
                    @endphp

                    <div class="border rounded-xl p-6">
                        {{-- Header layanan + tanggal selesai di kanan --}}
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900">{{ $serviceName }}</h3>
                                @if($serviceCode)
                                    <p class="text-sm text-gray-600">Kode Layanan: {{ $serviceCode }}</p>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600">
                                Selesai: {{ $doneAt->format('j/n/Y') }}
                            </p>
                        </div>

                        <p class="mt-5 mb-3 text-gray-900 font-medium">Dokumen Tersedia:</p>

                        @if($app->outputDocuments->isNotEmpty())
                            <div class="space-y-3">
                                @foreach ($app->outputDocuments as $doc)
                                    @php
                                        // Nama dokumen fleksibel
                                        $docName = $doc->nama
                                            ?? $doc->judul
                                            ?? $doc->nomor_surat
                                            ?? 'Dokumen';

                                        // Tanggal upload
                                        $uploadedAt = \Carbon\Carbon::parse($doc->tanggal_upload ?? $doc->created_at);

                                        // Link preview (opsi 1: via route download + query preview=1)
                                        $previewUrl = route('warga.downloads.download', [$doc, 'preview' => 1]);
                                        // Link download tetap via route yang sudah ada
                                        $downloadUrl = route('warga.downloads.download', $doc);
                                    @endphp

                                    <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg p-4">
                                        <div class="flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-green-100 text-green-700 flex items-center justify-center">
                                                <x-heroicon-o-document class="w-5 h-5"/>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900 leading-5">{{ $docName }}</p>
                                                <p class="text-sm text-gray-600">
                                                    Upload: {{ $uploadedAt->format('j/n/Y') }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            {{-- Tombol Preview (buka tab baru) --}}
                                            <a href="{{ $previewUrl }}" target="_blank"
                                               class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium">
                                                Preview
                                            </a>
                                            {{-- Tombol Download --}}
                                            <a href="{{ $downloadUrl }}"
                                               class="inline-flex items-center px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium">
                                                <x-heroicon-o-arrow-down-tray class="w-5 h-5 mr-2"/>
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800">
                                Dokumen sedang dipersiapkan oleh petugas. Silakan cek kembali nanti.
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-10">
                        <p class="text-lg">Belum ada dokumen yang siap diunduh.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Petunjuk Download --}}
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-5">
            <h4 class="font-semibold text-blue-900 mb-3">Petunjuk Download:</h4>
            <ul class="list-disc pl-5 space-y-1 text-blue-900">
                <li>Klik tombol <strong>“Preview”</strong> untuk melihat dokumen sebelum mengunduh</li>
                <li>Klik tombol <strong>“Download”</strong> untuk mengunduh dokumen ke perangkat Anda</li>
                <li>Simpan dokumen di tempat yang aman</li>
                <li>Jika ada masalah dengan dokumen, hubungi petugas melalui menu konsultasi</li>
            </ul>
        </div>
    </div>
</x-app-layout>
