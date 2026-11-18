<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <div x-data="{ uploadModal: false, selectedApp: {} }" class="p-6 sm:p-10 bg-gray-50">
        {{-- Header --}}
        <div class="mb-8 sm:mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Upload Hasil Layanan</h1>
            <p class="text-gray-600 mt-1">Upload dokumen hasil layanan untuk warga</p>
        </div>

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md">
                <p class="font-bold">Sukses!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Kartu Tabel --}}
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Permohonan Selesai</h2>
                <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                    {{ $completedApplications->count() }} permohonan selesai
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#1565C0] text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal selesai</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nama warga</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Jenis layanan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Status upload</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($completedApplications as $app)
                            @php
                                $doneAt = \Carbon\Carbon::parse($app->tanggal);
                                $hasDocs = $app->outputDocuments->isNotEmpty();
                            @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $doneAt->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $app->user->profile->nama }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">
                                    <p class="font-semibold">{{ $app->service->nama }}</p>
                                    @if(!empty($app->service->kode))
                                        <p class="text-xs text-gray-500">{{ $app->service->kode }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($hasDocs)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                            <x-heroicon-s-check class="h-4 w-4 mr-1"/>
                                            Sudah upload ({{ $app->outputDocuments->count() }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                            <x-heroicon-s-clock class="h-4 w-4 mr-1"/>
                                            Belum upload
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button
                                        type="button"
                                        @click="uploadModal = true; selectedApp = @js($app->load('user.profile','service','outputDocuments'))"
                                        class="inline-flex items-center font-semibold text-[#1565C0] hover:underline"
                                    >
                                        <x-heroicon-o-arrow-up-tray class="h-5 w-5 mr-1"/>
                                        Upload dokumen
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    Tidak ada permohonan selesai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Upload Dokumen --}}
        <div
            x-show="uploadModal"
            x-transition.opacity
            @keydown.escape.window="uploadModal = false"
            class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4"
            x-cloak
        >
            <div
                @click.outside="uploadModal = false"
                class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col"
            >
                <form action="{{ route('admin.uploads.store') }}" method="POST" enctype="multipart/form-data" class="contents">
                    @csrf
                    <input type="hidden" name="application_id" :value="selectedApp.id">

                    {{-- Header --}}
                    <div class="p-6 border-b flex items-start justify-between">
                        <h3 class="text-xl font-semibold">Upload Dokumen Hasil Layanan</h3>
                        <button type="button" @click="uploadModal = false" class="text-gray-400 hover:text-gray-600">
                            <x-heroicon-o-x-mark class="h-6 w-6"/>
                        </button>
                    </div>

                    {{-- BODY (scrollable) --}}
                    <div class="flex-1 overflow-y-auto">
                        {{-- Kartu Info --}}
                        <div class="px-6 pt-6">
                            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                                <h4 class="font-semibold text-blue-900 mb-3">Informasi Permohonan</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-3 gap-x-6">
                                    <div>
                                        <p class="text-blue-700 font-medium">Nama warga:</p>
                                        <p class="text-gray-900" x-text="selectedApp.user?.profile?.nama || '-'"></p>
                                    </div>
                                    <div>
                                        <p class="text-blue-700 font-medium">Jenis layanan:</p>
                                        <p class="text-gray-900" x-text="selectedApp.service?.nama || '-'"></p>
                                    </div>
                                    <div>
                                        <p class="text-blue-700 font-medium">NIK:</p>
                                        <p class="text-gray-900" x-text="selectedApp.user?.profile?.nik || '-'"></p>
                                    </div>
                                    <div>
                                        <p class="text-blue-700 font-medium">Tanggal selesai:</p>
                                        <p class="text-gray-900" x-text="selectedApp.tanggal ? new Date(selectedApp.tanggal).toLocaleDateString('id-ID') : '-'"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Dokumen sudah diupload --}}
                        <div class="px-6 pt-6" x-show="(selectedApp.output_documents || []).length">
                            <h4 class="font-semibold text-gray-800 mb-2">Dokumen yang sudah diupload</h4>

                            <template x-for="doc in selectedApp.output_documents" :key="doc.id">
                                <div class="mb-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 flex items-start justify-between">
                                    <div>
                                        <p class="font-semibold text-green-800"
                                           x-text="doc.nama_dokumen ?? doc.nomor_surat ?? doc.original_name ?? 'Dokumen'"></p>
                                        <p class="text-sm text-green-700">
                                            Upload:
                                            <span x-text="doc.tanggal_upload ? new Date(doc.tanggal_upload).toLocaleDateString('id-ID') : '-'"></span>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <a :href="doc.file_path ? (`/storage/` + doc.file_path) : '#'"
                                           target="_blank"
                                           class="inline-flex items-center font-semibold text-green-700 hover:underline">
                                            <x-heroicon-o-arrow-top-right-on-square class="h-5 w-5 mr-1"/>
                                            Buka
                                        </a>
                                        <form :action="`/admin/uploads/${doc.id}`" method="POST"
                                              x-data @submit.prevent="if (confirm('Hapus file ini?')) $el.submit()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center font-semibold text-red-600 hover:underline">
                                                <x-heroicon-o-trash class="h-5 w-5 mr-1"/>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Form Upload --}}
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama dokumen</label>
                                <input type="text" name="nama_dokumen"
                                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[#1565C0] focus:ring-[#1565C0]"
                                       placeholder="Contoh: KTP a.n. Rizky 2025">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nomor surat / dokumen <span class="text-red-500">*</span></label>
                                <input type="text" name="nomor_surat" required
                                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[#1565C0] focus:ring-[#1565C0]"
                                       placeholder="Contoh: 470/001/2024">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">File dokumen <span class="text-red-500">*</span></label>
                                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required
                                       class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                                <p class="mt-2 text-sm text-gray-500">Format: PDF, JPG, PNG (max 10MB)</p>
                            </div>
                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="p-6 bg-gray-50 rounded-b-2xl flex justify-end gap-3">
                        <button type="button" @click="uploadModal = false" class="bg-gray-500 hover:bg-gray-600 text-white font-bold px-4 py-2 rounded-lg">
                            Batal
                        </button>
                        <button type="submit" class="bg-[#1565C0] hover:bg-[#1252a0] text-white font-bold px-6 py-2 rounded-lg">
                            Upload dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
