<x-app-layout>
    <div x-data="{ addModal: false, editModal: false, deleteModal: false, selectedService: {} }" class="p-6 bg-gray-50">
        
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Jenis Layanan</h1>
            <p class="text-gray-600">Tambah, edit, dan kelola jenis layanan publik</p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <ul class="list-disc pl-6">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabel --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Daftar Layanan</h2>
                <button @click="addModal = true"
                    class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2">
                    <x-heroicon-o-plus class="w-5 h-5"/> <span>Tambah Layanan</span>
                </button>
            </div>

            <table class="min-w-full">
                <thead class="bg-[#1565C0] text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Kode</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Nama Layanan</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">SLA (Hari)</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Statistik Penggunaan</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($services as $service)
                        @php
                            $total = $service->applications()->count();
                            $selesai = $service->applications()->where('status', 'SELESAI')->count();
                            $proses = $service->applications()->where('status', 'DIPROSES')->count();
                            $pending = $service->applications()->where('status', 'MENUNGGU_VERIFIKASI')->count();
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono">{{ $service->kode }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $service->nama }}</p>
                                <p class="text-gray-500 text-sm">{{ $service->deskripsi }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700">
                                    {{ $service->sla_hari }} hari
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <p>Total: {{ $total }}</p>
                                <div class="flex space-x-3 text-xs">
                                    <span class="text-green-600">Selesai: {{ $selesai }}</span>
                                    <span class="text-blue-600">Proses: {{ $proses }}</span>
                                    <span class="text-yellow-600">Pending: {{ $pending }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col space-y-2">
                                    <button @click="editModal = true; selectedService = {{ $service }}"
                                        class="flex items-center text-blue-600 hover:text-blue-800">
                                        <x-heroicon-o-pencil-square class="w-5 h-5 mr-1"/> Edit
                                    </button>
                                    <button @click="deleteModal = true; selectedService = {{ $service }}"
                                        class="flex items-center text-red-600 hover:text-red-800">
                                        <x-heroicon-o-trash class="w-5 h-5 mr-1"/> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Modal Tambah --}}
        <div x-show="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-cloak>
            <div @click.outside="addModal = false" class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6">
                <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <h3 class="text-lg font-semibold mb-4">Tambah Layanan Baru</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Layanan *</label>
                        <input type="text" name="kode" required maxlength="10"
                            class="mt-1 form-input w-full uppercase"
                            placeholder="Contoh: KTP, KK, SKTM">
                        <p class="text-xs text-gray-500 mt-1">Kode unik untuk identifikasi layanan</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Layanan *</label>
                        <input type="text" name="nama" required class="mt-1 form-input w-full" placeholder="Nama lengkap layanan">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi *</label>
                        <textarea name="deskripsi" required rows="3" class="mt-1 form-input w-full" placeholder="Deskripsi singkat layanan"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SLA (Service Level Agreement) *</label>
                        <div class="flex items-center space-x-2">
                            <input type="number" name="sla_hari" required min="1" max="30"
                                class="form-input w-20" placeholder="7">
                            <span class="text-gray-600">hari kerja</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Target waktu penyelesaian layanan</p>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" @click="addModal = false" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-2 rounded">Tambah Layanan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit --}}
        <div x-show="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-cloak>
            <div @click.outside="editModal = false" class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6">
                <form :action="`/admin/services/${selectedService.id}`" method="POST" class="space-y-4">
                    @csrf @method('PUT')
                    <h3 class="text-lg font-semibold mb-4">Edit Layanan</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Layanan *</label>
                        <input type="text" name="kode" required maxlength="10" :value="selectedService.kode"
                            class="mt-1 form-input w-full uppercase">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Layanan *</label>
                        <input type="text" name="nama" required :value="selectedService.nama" class="mt-1 form-input w-full">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi *</label>
                        <textarea name="deskripsi" required rows="3" class="mt-1 form-input w-full" x-text="selectedService.deskripsi"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SLA (Service Level Agreement) *</label>
                        <div class="flex items-center space-x-2">
                            <input type="number" name="sla_hari" required min="1" max="30" :value="selectedService.sla_hari"
                                class="form-input w-20">
                            <span class="text-gray-600">hari kerja</span>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" @click="editModal = false" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-2 rounded">Update</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Hapus --}}
        <div x-show="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-cloak>
            <div @click.outside="deleteModal = false" class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold">Konfirmasi Hapus</h3>
                <p class="mt-2 text-gray-600">Yakin ingin menghapus layanan <strong x-text="selectedService.nama"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
                <form :action="`/admin/services/${selectedService.id}`" method="POST" class="mt-6 flex justify-end space-x-3">
                    @csrf @method('DELETE')
                    <button type="button" @click="deleteModal = false" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Batal</button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
