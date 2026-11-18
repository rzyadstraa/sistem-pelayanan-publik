<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>
    <div
        x-data="{ addModal:false, editModal:false, selected:{ id:null, status:'TERJADWAL', tanggal_waktu:'' } }"
        class="p-6 bg-gray-50"
    >
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Jadwal Layanan Online</h1>
            <p class="text-gray-600">Kelola jadwal konsultasi dan verifikasi dengan warga</p>
        </div>

        {{-- Ringkasan (4 kartu) --}}
        @php
            $totalSchedules = $schedules->count();
            $waCount        = $schedules->where('metode','WA')->count();
            $chatCount      = $schedules->where('metode','Chat')->count();
            $needSchedule   = $unscheduledApplications->count();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-5 flex items-center">
                <div class="bg-blue-50 text-[#1565C0] p-3 rounded-full">
                    <x-dynamic-component :component="'heroicon-o-calendar'" class="w-6 h-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Jadwal</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalSchedules }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-5 flex items-center">
                <div class="bg-green-50 text-green-600 p-3 rounded-full">
                    <x-dynamic-component :component="'heroicon-o-phone'" class="w-6 h-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">WhatsApp</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $waCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-5 flex items-center">
                <div class="bg-blue-50 text-blue-600 p-3 rounded-full">
                    <x-dynamic-component :component="'heroicon-o-chat-bubble-left-right'" class="w-6 h-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Chat Online</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $chatCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-5 flex items-center">
                <div class="bg-yellow-50 text-yellow-600 p-3 rounded-full">
                    <x-dynamic-component :component="'heroicon-o-clock'" class="w-6 h-6"/>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Perlu Dijadwalkan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $needSchedule }}</p>
                </div>
            </div>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                <p class="font-medium">Terjadi kesalahan.</p>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabel Jadwal --}}
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Daftar Jadwal</h2>
                <button @click="addModal=true"
                        class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-4 py-2 rounded font-medium"
                        @disabled($unscheduledApplications->isEmpty())>
                    <x-heroicon-o-plus class="w-5 h-5 inline-block mr-1"/> Buat Jadwal Baru
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#1565C0] text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium">Tanggal & Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium">Warga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium">Layanan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium">Metode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium">No. WhatsApp</th>
                            <th class="px-6 py-3 text-left text-xs font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($schedules as $schedule)
                            <tr>
                                <td class="px-6 py-4 text-sm">
                                    {{ \Carbon\Carbon::parse($schedule->tanggal_waktu)->isoFormat('D MMM YYYY, HH:mm') }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $schedule->application->user->profile->nama }}
                                    <p class="text-xs text-gray-500">NIK: {{ $schedule->application->user->profile->nik }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $schedule->application->service->nama }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                        {{ $schedule->metode === 'WA' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $schedule->metode === 'WA' ? 'WhatsApp' : 'Chat Online' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                        @if($schedule->status=='TERJADWAL') bg-blue-100 text-blue-800
                                        @elseif($schedule->status=='SELESAI') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ $schedule->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $schedule->application->user->profile->no_wa ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-sm space-y-1">
                                    {{-- Tombol Edit: set 'selected' dengan format datetime yang kompatibel input --}}
                                    <button
                                        @click="
                                            editModal = true;
                                            selected = {
                                                id: {{ $schedule->id }},
                                                status: '{{ $schedule->status }}',
                                                tanggal_waktu: '{{ \Carbon\Carbon::parse($schedule->tanggal_waktu)->format('Y-m-d\TH:i') }}'
                                            };
                                        "
                                        class="text-blue-600 hover:underline flex items-center">
                                        <x-heroicon-o-pencil-square class="w-5 h-5 mr-1"/> Edit
                                    </button>

                                    {{-- Tombol Hubungi (WA & Chat -> tetap lewat WA link) --}}
                                    @php
                                        $waNumber = preg_replace('/^0/', '62', $schedule->application->user->profile->no_wa ?? '');
                                        $msg = "Halo {$schedule->application->user->profile->nama}, ini dari Kecamatan Gebog terkait jadwal layanan {$schedule->application->service->nama}.";
                                    @endphp
                                    @if($waNumber)
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($msg) }}"
                                           target="_blank" class="text-green-600 hover:underline flex items-center">
                                           <x-heroicon-o-phone class="w-5 h-5 mr-1"/> Hubungi
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500">Belum ada jadwal dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Tambah Jadwal --}}
        <div x-show="addModal" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div @click.outside="addModal=false" class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Buat Jadwal Baru</h3>
                    <button @click="addModal=false" class="text-gray-400 hover:text-gray-600">
                        <x-heroicon-o-x-mark class="w-6 h-6"/>
                    </button>
                </div>
                <form action="{{ route('admin.schedules.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm">Permohonan</label>
                        <select name="application_id" required class="form-input w-full">
                            <option value="">Pilih permohonan yang sudah diverifikasi</option>
                            @foreach ($unscheduledApplications as $app)
                                <option value="{{ $app->id }}">
                                    {{ $app->user->profile->nama }} - {{ $app->service->nama }}
                                    ({{ \Carbon\Carbon::parse($app->tanggal)->isoFormat('D MMM YYYY') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Tanggal & Waktu</label>
                        <input type="datetime-local" name="tanggal_waktu" required class="form-input w-full">
                    </div>
                    <div>
                        <label class="block text-sm">Metode</label>
                        <select name="metode" required class="form-input w-full">
                            <option value="WA">WhatsApp Video Call</option>
                            <option value="Chat">Chat Online</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Status</label>
                        <select name="status" required class="form-input w-full">
                            <option value="TERJADWAL">TERJADWAL</option>
                            <option value="SELESAI">SELESAI</option>
                            <option value="DIBATALKAN">DIBATALKAN</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" @click="addModal=false" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Jadwal (Update + Hapus berdampingan, tanpa nested form) --}}
        <div x-show="editModal" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div @click.outside="editModal=false" class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Edit Jadwal</h3>
                    <button @click="editModal=false" class="text-gray-400 hover:text-gray-600">
                        <x-heroicon-o-x-mark class="w-6 h-6"/>
                    </button>
                </div>

                {{-- Form Update --}}
                <form :action="`/admin/schedules/${selected.id}`" method="POST" class="space-y-4" id="updateForm">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm mb-1">Tanggal & Waktu</label>
                        <input type="datetime-local" name="tanggal_waktu"
                               :value="selected.tanggal_waktu"
                               required class="form-input w-full">
                    </div>

                    <div>
                        <label class="block text-sm mb-1">Status</label>
                        <select name="status" required class="form-input w-full">
                            <option value="TERJADWAL" :selected="selected.status === 'TERJADWAL'">TERJADWAL</option>
                            <option value="SELESAI" :selected="selected.status === 'SELESAI'">SELESAI</option>
                            <option value="DIBATALKAN" :selected="selected.status === 'DIBATALKAN'">DIBATALKAN</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button"
                                @click="if(confirm('Hapus jadwal ini?')) $refs.delForm.submit()"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                            Hapus
                        </button>
                        <button type="submit"
                                class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-2 rounded">
                            Update
                        </button>
                    </div>
                </form>

                {{-- Hidden Delete Form (bukan nested) --}}
                <form x-ref="delForm" :action="`/admin/schedules/${selected.id}`" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>