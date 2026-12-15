<x-app-layout>
    <div x-data="{ detailModal: false, rejectModal: false, confirmApprove: false, selectedApp: {} }" class="p-6 sm:p-10 bg-gray-50">
        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Permohonan Masuk</h1>
            <p class="text-gray-600 mt-1">Kelola permohonan yang menunggu verifikasi</p>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md">
                <p class="font-bold">Sukses!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <x-flash-error />
        <x-wa-notify />

        {{-- Kartu Utama --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-5 sm:p-6 flex justify-between items-center border-b">
                {{-- judul tabel diperkecil --}}
                <h2 class="text-lg font-semibold text-gray-800">Daftar Permohonan</h2>
                <span class="bg-yellow-100 text-yellow-800 text-sm font-semibold px-4 py-2 rounded-full">
                    {{ $applications->count() }} menunggu verifikasi
                </span>
            </div>

            @if ($applications->isEmpty())
                {{-- EMPTY STATE seperti screenshot --}}
                <div class="p-12 sm:p-16 flex flex-col items-center justify-center text-center">
                    <x-heroicon-o-clipboard-document-list class="h-12 w-12 text-gray-400 mb-3"/>
                    <p class="text-base font-semibold text-gray-700">Tidak ada permohonan baru</p>
                    <p class="text-sm text-gray-500 mt-1">Semua permohonan sudah diverifikasi</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-[#1565C0] text-white">
                            <tr>
                                {{-- header kolom dibuat kecil --}}
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Tanggal</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Nama Warga</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">NIK</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Jenis Layanan</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">No. WhatsApp</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($applications as $app)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ \Carbon\Carbon::parse($app->tanggal)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">
                                        {{ $app->user->profile->nama }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $app->user->profile->nik }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <p class="font-semibold">{{ $app->service->nama }}</p>
                                        <p class="text-xs">SLA: {{ $app->service->sla_hari }} hari kerja</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $app->user->profile->no_wa }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex flex-col items-start space-y-2">
                                            {{-- pakai @js agar objeknya valid di Alpine --}}
                                            <button
                                                @click="
                                                    detailModal = true;
                                                    confirmApprove = false;
                                                    selectedApp = @js($app->load('user.profile', 'service', 'documents'))
                                                "
                                                class="font-semibold text-blue-600 hover:text-blue-800"
                                            >
                                                Detail
                                            </button>

                                            @php
                                                $waNumber = preg_replace('/^0/', '62', $app->user->profile->no_wa);
                                                $waMessage = urlencode("Halo {$app->user->profile->nama}, kami dari Kecamatan Gebog ingin melakukan verifikasi permohonan {$app->service->nama} Anda.");
                                            @endphp
                                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank"
                                               class="flex items-center font-semibold text-green-600 hover:text-green-800">
                                                <x-heroicon-o-phone class="h-4 w-4 mr-1" />
                                                WA Call
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Modal Detail --}}
        <div
            x-show="detailModal"
            x-transition.opacity
            @keydown.escape.window="detailModal = false; confirmApprove = false"
            class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4"
            x-cloak
        >
            {{-- Kontainer Modal --}}
            <div
                @click.outside="detailModal = false; confirmApprove = false"
                class="bg-white rounded-xl shadow-xl max-w-3xl w-full overflow-hidden"
            >
                {{-- Header Modal --}}
                <div class="p-5 flex justify-between items-center border-b">
                    <h3 class="text-xl font-semibold text-gray-800">
                        Detail Permohonan - Verifikasi
                    </h3>
                    <button @click="detailModal = false; confirmApprove = false" class="text-gray-400 hover:text-gray-600">
                        <x-heroicon-o-x-mark class="h-6 w-6"/>
                    </button>
                </div>

                {{-- Isi Modal --}}
                <div class="p-6 space-y-6">
                    {{-- Data Warga --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nama Warga</label>
                            <p class="text-gray-900 text-base font-semibold" x-text="selectedApp.user?.profile?.nama"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Jenis Layanan</label>
                            <p class="text-gray-900 text-base font-semibold" x-text="selectedApp.service?.nama"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">NIK</label>
                            <p class="text-gray-900 text-base" x-text="selectedApp.user?.profile?.nik"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Tanggal Pengajuan</label>
                            <p class="text-gray-900 text-base" x-text="new Date(selectedApp.tanggal).toLocaleDateString('id-ID')"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Alamat</label>
                            <p class="text-gray-900 text-base" x-text="selectedApp.user?.profile?.alamat"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">No. WhatsApp</label>
                            <div class="flex items-center space-x-2">
                                <p class="text-gray-900 text-base" x-text="selectedApp.user?.profile?.no_wa"></p>
                                <a :href="`https://wa.me/${(selectedApp.user?.profile?.no_wa || '').replace(/^0/, '62')}`"
                                target="_blank"
                                class="bg-teal-500 hover:bg-teal-600 text-white text-xs font-bold py-1 px-3 rounded-md">
                                    Hubungi
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Dokumen --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-2">Dokumen yang Diupload</label>
                        <div class="border rounded-md divide-y">
                            <template x-for="doc in (selectedApp.documents || [])" :key="doc.id">
                                <div class="p-3 flex justify-between items-center">
                                    <div>
                                        <p class="font-semibold text-gray-800" x-text="doc.nama_dokumen"></p>
                                        <p class="text-xs text-gray-500" x-text="(doc.file_path || '').split('/').pop()"></p>
                                    </div>
                                    <a
                                        :href="doc.url"
                                        target="_blank"
                                        class="text-blue-600 hover:underline text-sm font-semibold"
                                    >
                                        Lihat File
                                    </a>
                                </div>
                            </template>

                            <template x-if="!selectedApp.documents || selectedApp.documents.length === 0">
                                <p class="p-3 text-gray-500 text-sm">Tidak ada dokumen yang dilampirkan.</p>
                            </template>
                        </div>
                    </div>

                    {{-- Konfirmasi Setujui --}}
                    <div x-show="confirmApprove" x-transition class="rounded-lg border border-green-300 bg-green-50 p-5">
                        <h4 class="text-green-800 font-semibold text-lg mb-1">Konfirmasi Persetujuan</h4>
                        <p class="text-green-800/90">
                            Permohonan akan disetujui dan status berubah menjadi <span class="font-semibold">"Diproses"</span>.
                            Jika perlu konsultasi dengan warga, buat jadwal di menu <span class="font-semibold">"Jadwal Konsultasi"</span> (opsional).
                        </p>

                        <div class="mt-4 flex items-center space-x-3">
                            <form :action="`/admin/applications/${selectedApp.id}/approve`" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2 rounded-lg">
                                    Ya, Setujui
                                </button>
                            </form>

                            <button type="button"
                                    @click="confirmApprove = false"
                                    class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white font-bold px-5 py-2 rounded-lg">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Footer Modal (fix bawah kotak) --}}
                <div class="p-5 flex justify-end space-x-4 bg-white rounded-b-xl" x-show="!confirmApprove">
                    <button @click="detailModal = false; rejectModal = true" type="button"
                            class="flex items-center bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2.5 rounded-lg">
                        <x-heroicon-s-x-mark class="h-5 w-5 mr-2"/>
                        Tolak
                    </button>

                    <button type="button"
                            @click="confirmApprove = true"
                            class="flex items-center bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2.5 rounded-lg">
                        <x-heroicon-s-check class="h-5 w-5 mr-2"/>
                        Setujui
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal Tolak: alasan wajib (min. 10 karakter) dan akan terlihat oleh warga di riwayat status --}}
        <div x-show="rejectModal" x-transition.opacity @keydown.escape.window="rejectModal = false" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4" x-cloak>
            <div
                x-data="{ reason: '' }"
                x-effect="if (rejectModal) { reason = ''; $nextTick(() => $refs.reason.focus()) }"
                @click.outside="rejectModal = false"
                class="bg-white rounded-xl shadow-xl max-w-lg w-full overflow-hidden"
            >
                <div class="p-5 flex justify-between items-center border-b">
                    <h3 class="text-xl font-semibold text-gray-800">Tolak Permohonan</h3>
                    <button type="button" @click="rejectModal = false" class="text-gray-400 hover:text-gray-600">
                        <x-heroicon-o-x-mark class="h-6 w-6"/>
                    </button>
                </div>

                <form :action="`/admin/applications/${selectedApp.id}/reject`" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div class="rounded-lg bg-gray-50 p-3 text-sm">
                            <p class="text-gray-500">Permohonan</p>
                            <p class="font-semibold text-gray-800">
                                <span x-text="selectedApp.service?.nama"></span> &middot;
                                <span x-text="selectedApp.user?.profile?.nama"></span>
                            </p>
                        </div>

                        <div>
                            <label for="reject-reason" class="block text-sm font-medium text-gray-700">
                                Alasan penolakan <span class="text-red-500">*</span>
                            </label>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <template x-for="preset in ['Dokumen pendukung tidak lengkap.', 'Dokumen tidak terbaca atau buram.', 'Data pada dokumen tidak sesuai dengan data pemohon.']" :key="preset">
                                    <button type="button" @click="reason = preset"
                                            class="text-xs px-2.5 py-1 rounded-full border border-gray-300 text-gray-600 hover:bg-gray-100"
                                            x-text="preset"></button>
                                </template>
                            </div>
                            <textarea id="reject-reason" name="reason" x-ref="reason" x-model="reason" rows="4" required minlength="10"
                                      class="mt-2 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"
                                      placeholder="Jelaskan apa yang perlu diperbaiki warga..."></textarea>
                            <p class="mt-1 text-xs" :class="reason.trim().length >= 10 ? 'text-gray-500' : 'text-red-600'">
                                Minimal 10 karakter (<span x-text="reason.trim().length"></span>/10). Alasan ini akan dilihat warga.
                            </p>
                        </div>
                    </div>

                    <div class="p-5 flex justify-end space-x-3 bg-gray-50">
                        <button type="button" @click="rejectModal = false"
                                class="px-5 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold">
                            Batal
                        </button>
                        <button type="submit" :disabled="reason.trim().length < 10"
                                class="flex items-center px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-bold disabled:opacity-50 disabled:cursor-not-allowed">
                            <x-heroicon-s-x-mark class="h-5 w-5 mr-2"/>
                            Tolak Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
