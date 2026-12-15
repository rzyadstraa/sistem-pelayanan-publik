<x-app-layout>
    <div class="p-6 bg-gray-50">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Contact</h1>
            <p class="text-gray-600">Informasi kontak resmi Kecamatan Gebog</p>
        </div>

        @php
            $waMessage  = 'Halo, saya ingin konsultasi mengenai layanan di Kecamatan Gebog.';
            $waUrl      = 'https://wa.me/628123456789?text='.urlencode($waMessage);

            $mailSubj   = 'Konsultasi Layanan Kecamatan Gebog';
            $mailBody   = "Halo,\n\nSaya ingin konsultasi mengenai layanan di Kecamatan Gebog.\n\nTerima kasih.";
            $mailtoUrl  = 'mailto:kec.gebog@gmail.com?subject='.urlencode($mailSubj).'&body='.urlencode($mailBody);
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Kolom kiri: Informasi Kontak Resmi --}}
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 bg-[#1565C0] text-white rounded-t-lg">
                    <h2 class="text-lg font-semibold">Informasi Kontak Resmi</h2>
                </div>

                <div class="p-6 space-y-6">
                    {{-- WhatsApp --}}
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <x-heroicon-o-chat-bubble-left-right class="w-6 h-6 text-green-600" />
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-2">WhatsApp Petugas</h3>
                            <p class="text-gray-600 mb-3">+62 812-3456-7890</p>
                            <a href="{{ $waUrl }}" target="_blank"
                               class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                                <x-heroicon-o-phone class="w-5 h-5" />
                                <span>Hubungi via WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <x-heroicon-o-envelope class="w-6 h-6 text-blue-600" />
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-2">Email Resmi</h3>
                            <p class="text-gray-600 mb-3">kec.gebog@gmail.com</p>
                            <a href="{{ $mailtoUrl }}"
                               class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                                <x-heroicon-o-paper-airplane class="w-5 h-5" />
                                <span>Kirim Email</span>
                            </a>
                        </div>
                    </div>

                    {{-- Alamat Kantor --}}
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                            <x-heroicon-o-building-office class="w-6 h-6 text-gray-600" />
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-2">Alamat Kantor</h3>
                            <p class="text-gray-600">
                                Jl. Rahtawu Raya No. 2, Gondosari<br>
                                Gebog, Kudus, Jawa Tengah 59333<br>
                                Indonesia
                            </p>
                        </div>
                    </div>

                    {{-- Jam Layanan --}}
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <x-heroicon-o-clock class="w-6 h-6 text-yellow-600" />
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-2">Jam Layanan</h3>
                            <div class="text-gray-600 space-y-1">
                                <p><strong>Senin - Kamis:</strong> 08:00 - 16:00 WIB</p>
                                <p><strong>Jumat:</strong> 08:00 - 11:00 WIB</p>
                                <p><strong>Sabtu - Minggu:</strong> Tutup</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom kanan: Info cepat + darurat + FAQ --}}
            <div class="space-y-6">
                {{-- Informasi Layanan --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                        <x-heroicon-o-information-circle class="w-6 h-6 mr-2 text-blue-600"/>
                        Informasi Layanan
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Layanan Online:</span>
                            <span class="text-green-600 font-medium">24/7</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Respons WhatsApp:</span>
                            <span class="text-blue-600 font-medium">1-2 jam</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Respons Email:</span>
                            <span class="text-blue-600 font-medium">1-2 hari</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Bahasa:</span>
                            <span class="text-gray-900 font-medium">Indonesia</span>
                        </div>
                    </div>
                </div>

                {{-- Kontak Darurat --}}
                <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                    <h3 class="font-semibold text-red-900 mb-4 flex items-center">
                        <x-heroicon-o-exclamation-triangle class="w-6 h-6 mr-2"/>
                        Kontak Darurat
                    </h3>
                    <div class="text-sm space-y-2">
                        <div>
                            <span class="text-red-700">Kepala Kecamatan:</span>
                            <p class="font-medium text-red-900">+62 852-2634-3688</p>
                        </div>
                        <div>
                            <span class="text-red-700">Sekretariat:</span>
                            <p class="font-medium text-red-900">+62 814-3456-7890</p>
                        </div>
                    </div>
                </div>

                {{-- FAQ --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                        <x-heroicon-o-question-mark-circle class="w-6 h-6 mr-2 text-gray-700"/>
                        FAQ
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="font-medium text-gray-900">Bagaimana cara mengajukan permohonan?</p>
                            <p class="text-gray-600">Login ke sistem, pilih menu "Ajukan Permohonan"</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Berapa lama proses layanan?</p>
                            <p class="text-gray-600">Sesuai SLA masing-masing layanan (1–14 hari kerja)</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Apakah ada biaya layanan?</p>
                            <p class="text-gray-600">Semua layanan gratis, tanpa dipungut biaya sepeserpun</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tips Menghubungi --}}
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="font-medium text-blue-900 mb-3 flex items-center">
                <x-heroicon-o-light-bulb class="w-6 h-6 mr-2"/>
                Tips Menghubungi Kami:
            </h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• Gunakan WhatsApp untuk respons yang lebih cepat</li>
                <li>• Sertakan nama lengkap dan NIK saat menghubungi</li>
                <li>• Untuk keluhan layanan, gunakan email resmi</li>
                <li>• Jam layanan terbaik: 09:00 – 15:00 WIB</li>
                <li>• Hindari menghubungi di luar jam kerja kecuali urgent</li>
            </ul>
        </div>
    </div>
</x-app-layout>
