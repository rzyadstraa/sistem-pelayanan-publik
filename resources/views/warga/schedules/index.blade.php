<x-app-layout>
    <div class="p-6 bg-gray-50">
        {{-- Header halaman --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-1">Jadwal Pelayanan Online</h1>
            <p class="text-gray-600">Jadwal konsultasi dan verifikasi dengan petugas untuk permohonan Anda</p>
        </div>

        {{-- Card utama --}}
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Jadwal Anda</h2>
            </div>

            <div class="p-6 space-y-6">
                @forelse ($schedules as $schedule)
                    @php
                        $serviceName = $schedule->application->service->nama ?? '-';
                        $serviceCode = $schedule->application->service->kode ?? '';
                        $tgl         = \Carbon\Carbon::parse($schedule->tanggal_waktu);

                        // Format label tanggal & waktu
                        $tglLabel    = $tgl->isoFormat('D/M/YYYY, HH.mm');

                        // Nomor WA petugas (tetap ke nomor ini)
                        $petugasPhoneE164   = '6281234567890';
                        $petugasPhonePretty = '+62 812-3456-7890';

                        // Pesan default untuk WA
                        $msg = "Halo Pak/Bu, saya ingin menindaklanjuti jadwal layanan {$serviceName} pada ".
                               $tgl->isoFormat('D MMMM YYYY, HH.mm').". Terima kasih.";
                        $whatsAppUrl = "https://wa.me/{$petugasPhoneE164}?text=".urlencode($msg);

                        // Badge metode & status
                        $metode = $schedule->metode === 'WA' ? 'WhatsApp Video Call' : 'Chat Online';
                        $metodeBadge = $schedule->metode === 'WA'
                            ? 'bg-green-50 text-green-700 ring-1 ring-green-200'
                            : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200';

                        $status = strtoupper($schedule->status ?? '-');
                        $statusBadge = match($status) {
                            'TERJADWAL'  => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200',
                            'SELESAI'    => 'bg-green-50 text-green-700 ring-1 ring-green-200',
                            'DIBATALKAN' => 'bg-red-50 text-red-600 ring-1 ring-red-200',
                            default      => 'bg-gray-50 text-gray-700 ring-1 ring-gray-200',
                        };
                    @endphp

                    <div class="border rounded-xl p-6">
                        {{-- Header layanan --}}
                        <div class="flex items-start gap-3 mb-4">
                            <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <x-heroicon-o-identification class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $serviceName }}</h3>
                                @if($serviceCode)
                                    <p class="text-sm text-gray-600">{{ $serviceCode }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Detail jadwal --}}
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <p class="text-sm text-gray-600">Tanggal & Waktu</p>
                                <p class="mt-1 font-medium text-gray-900">{{ $tglLabel }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Metode</p>
                                <span class="inline-flex mt-1 px-3 py-1 text-xs font-semibold rounded-full {{ $metodeBadge }}">
                                    {{ $metode }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status</p>
                                <span class="inline-flex mt-1 px-3 py-1 text-xs font-semibold rounded-full {{ $statusBadge }}">
                                    {{ $status }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Petugas</p>
                                <p class="mt-1 font-medium text-gray-900">{{ $schedule->petugas->username ?? 'Petugas' }}</p>
                            </div>
                        </div>

                        {{-- Aksi: Hubungi via WA ke nomor petugas --}}
                        <div class="mt-5">
                            @if($schedule->metode === 'WA')
                                <a href="{{ $whatsAppUrl }}" target="_blank"
                                   class="inline-flex items-center px-4 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                                    <span class="mr-2 inline-flex items-center justify-center w-5 h-5 rounded bg-emerald-700">
                                        <x-heroicon-o-device-phone-mobile class="w-4 h-4 text-white"/>
                                    </span>
                                    Hubungi via WhatsApp
                                </a>
                                <p class="mt-2 text-xs text-gray-500">
                                    Mengarah ke nomor petugas: {{ $petugasPhonePretty }}
                                </p>
                            @else
                                <a href="#"
                                   class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white opacity-60 cursor-not-allowed"
                                   title="Fitur chat online belum tersedia">
                                    <x-heroicon-o-chat-bubble-left-right class="w-5 h-5 mr-2"/>
                                    Hubungi via Chat
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-gray-500">
                        <p class="text-lg font-medium">Belum ada jadwal untuk Anda.</p>
                        <p>Jadwal akan muncul setelah permohonan Anda diverifikasi.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Informasi penting --}}
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-5">
            <h4 class="font-semibold text-blue-900 mb-3">Informasi Penting:</h4>
            <ul class="list-disc pl-5 space-y-1 text-blue-900">
                <li>Pastikan Anda hadir tepat waktu sesuai jadwal yang telah ditentukan</li>
                <li>Siapkan dokumen asli untuk proses verifikasi</li>
                <li>Untuk video call WhatsApp, pastikan koneksi internet stabil</li>
                <li>Jika berhalangan hadir, hubungi petugas minimal 1 hari sebelumnya</li>
                <li>Jadwal dibuat secara manual oleh admin setelah permohonan diverifikasi</li>
            </ul>
        </div>
    </div>
</x-app-layout>
