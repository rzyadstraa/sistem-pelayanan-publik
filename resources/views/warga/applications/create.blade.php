<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <div
        x-data="{
            // Minimal satu dokumen pendukung: form langsung menyediakan satu baris
            documents: [{}],
            addDocument(){ this.documents.push({}); },
            removeDocument(i){ if (this.documents.length > 1) this.documents.splice(i,1); }
        }"
        class="p-6 sm:p-10 bg-gray-50"
    >
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Ajukan Permohonan</h1>
            <p class="text-gray-600">Ajukan permohonan layanan administrasi</p>
        </div>

        <x-flash-error />

        {{-- Card Form --}}
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Form Permohonan</h2>
            </div>

            <form action="{{ route('warga.applications.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
                @csrf

                {{-- Jenis Layanan --}}
                <div>
                    <label for="service_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Layanan <span class="text-red-500">*</span>
                    </label>
                    <select id="service_id" name="service_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1565C0] focus:ring-[#1565C0]">
                        <option value="">Pilih jenis layanan</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" @selected(old('service_id', $selectedServiceId) == $service->id)>
                                {{ $service->nama }} (SLA: {{ $service->sla_hari }} hari kerja)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Dokumen Pendukung --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-medium text-gray-700">Dokumen Pendukung <span class="text-red-500">*</span> <span class="font-normal text-gray-500">(minimal 1)</span></label>
                        <button type="button"
                                @click="addDocument"
                                class="inline-flex items-center bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md font-medium">
                            Tambah Dokumen
                        </button>
                    </div>

                    {{-- Empty state --}}
                    <template x-if="documents.length === 0">
                        <div class="text-center py-10 text-gray-500 border-2 border-dashed border-gray-200 rounded-lg">
                            Belum ada dokumen ditambahkan
                        </div>
                    </template>

                    {{-- Rows --}}
                    <div class="space-y-4" x-cloak>
                        <template x-for="(doc, i) in documents" :key="i">
                            <div class="border rounded-lg p-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Dokumen</label>
                                        <input :name="`documents[${i}][nama_dokumen]`" type="text" required
                                               class="form-input w-full rounded-md border-gray-300 focus:border-[#1565C0] focus:ring-[#1565C0]"
                                               placeholder="Contoh: KTP, KK, dll">
                                    </div>

                                    <div class="flex items-end gap-2">
                                        <div class="flex-1">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">File</label>
                                            <input :name="`documents[${i}][file]`" type="file" required accept=".pdf,.jpg,.jpeg,.png"
                                                   class="block w-full text-sm text-gray-600
                                                          file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0
                                                          file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700
                                                          hover:file:bg-blue-100">
                                        </div>
                                        <button type="button"
                                                @click="removeDocument(i)"
                                                x-show="documents.length > 1"
                                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Informasi Penting --}}
                <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-5 text-sm text-yellow-900">
                    <p class="font-semibold mb-2">Informasi Penting:</p>
                    <ul class="list-disc ml-5 space-y-1">
                        <li>Pastikan semua dokumen yang diupload jelas dan dapat dibaca</li>
                        <li>Format file yang diperbolehkan: PDF, JPG, PNG</li>
                        <li>Ukuran maksimal file: 5 MB per dokumen</li>
                        <li>Petugas akan menghubungi Anda via WhatsApp untuk verifikasi</li>
                    </ul>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-3 rounded-lg font-medium">
                        Ajukan Permohonan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
