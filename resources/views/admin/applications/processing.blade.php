<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <div
        x-data="{
            detailModal: false,
            selectedApp: {},
            checklistItems: ['Verifikasi dokumen warga','Proses administrasi internal','Persiapan dokumen output','Review dan tanda tangan'],
            checkedItems: [],
            openDetail(app){ this.selectedApp = app; this.checkedItems = []; this.detailModal = true; },
            slaInfo(){
                const sla = Number(this.selectedApp?.service?.sla_hari ?? 0);
                const start = this.selectedApp?.tanggal ? new Date(this.selectedApp.tanggal) : null;
                if(!start) return {text:'-', cls:'bg-gray-100 text-gray-800'};
                const today = new Date();
                const ms = today.setHours(0,0,0,0) - new Date(start.setHours(0,0,0,0));
                const days = Math.max(0, Math.floor(ms/86400000));
                const late = days > sla;
                return { text: late ? 'Terlambat' : 'Tepat Waktu', cls: late ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' };
            }
        }"
        class="p-6 sm:p-10 bg-gray-50"
    >
        {{-- Header Halaman --}}
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Proses Permohonan</h1>
            <p class="text-gray-600 mt-1">Kelola permohonan yang sedang diproses</p>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md">
                <p class="font-bold">Sukses!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Kartu Utama --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-5 sm:p-6 flex justify-between items-center border-b">
                {{-- judul tabel diperkecil --}}
                <h2 class="text-lg font-semibold text-gray-800">Permohonan Dalam Proses</h2>
                <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-4 py-2 rounded-full">
                    {{ $applications->count() }} sedang diproses
                </span>
            </div>

            @if ($applications->isEmpty())
                {{-- EMPTY STATE seperti screenshot --}}
                <div class="p-12 sm:p-16 flex flex-col items-center justify-center text-center">
                    <x-heroicon-o-cog-6-tooth class="h-12 w-12 text-purple-300 mb-3"/>
                    <p class="text-base font-semibold text-gray-700">Tidak ada permohonan diproses</p>
                    <p class="text-sm text-gray-500 mt-1">Semua permohonan sudah selesai atau belum disetujui</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-[#1565C0] text-white">
                            <tr>
                                {{-- header kolom dibuat kecil --}}
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Tanggal mulai</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Nama warga</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Jenis layanan</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Status SLA</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Hari berlalu</th>
                                <th class="px-6 py-2.5 text-left text-xs font-semibold tracking-wide">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($applications as $app)
                                @php
                                    $startAt = $app->tanggal; // bisa diganti tanggal mulai status "DIPROSES" jika ada
                                    $mulai   = \Carbon\Carbon::parse($startAt)->startOfDay();
                                    $today   = now()->startOfDay();
                                    $hariBerlalu = max(0, $mulai->diffInDays($today, false)); // signed + clamp
                                    $slaLimit = (int) ($app->service->sla_hari ?? 0);
                                    $isLate   = $hariBerlalu > $slaLimit;
                                    $slaStatus = $isLate ? 'Terlambat' : 'Tepat Waktu';
                                    $slaColor  = $isLate ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800';
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $mulai->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">{{ $app->user->profile->nama }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <p class="font-semibold">{{ $app->service->nama }}</p>
                                        <p class="text-xs">SLA: {{ $slaLimit }} hari</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $slaColor }}">
                                            {{ $slaStatus }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $hariBerlalu }} / {{ $slaLimit }} hari
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <button
                                            type="button"
                                            @click="openDetail(@js($app->load('user.profile','service')))"
                                            class="font-semibold text-blue-600 hover:text-blue-800"
                                        >
                                            Detail & Proses
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                {{-- tidak dipakai karena kita sudah punya empty-state di atas --}}
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Modal Detail & Proses --}}
        <div
            x-show="detailModal"
            x-transition.opacity
            @keydown.escape.window="detailModal = false"
            class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4"
            x-cloak
        >
            <div @click.outside="detailModal = false" class="bg-white rounded-lg shadow-xl max-w-3xl w-full">
                <div class="p-5 border-b flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800">Proses Permohonan</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-600" @click="detailModal=false">
                        <x-heroicon-o-x-mark class="h-6 w-6"/>
                    </button>
                </div>

                <div class="p-6 space-y-6">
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
                            <label class="block text-sm font-medium text-gray-500">Tanggal Mulai Proses</label>
                            <p class="text-gray-900 text-base" x-text="selectedApp.tanggal ? new Date(selectedApp.tanggal).toLocaleDateString('id-ID') : '-'"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Alamat</label>
                            <p class="text-gray-900 text-base" x-text="selectedApp.user?.profile?.alamat"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status SLA</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold"
                                  :class="slaInfo().cls"
                                  x-text="slaInfo().text"></span>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="font-medium text-blue-900 mb-3">Checklist Proses <span x-text="selectedApp.service?.nama"></span></h4>
                        <div class="space-y-3">
                            <template x-for="(item, i) in checklistItems" :key="i">
                                <label class="flex items-center">
                                    <input type="checkbox" :value="item" x-model="checkedItems" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <span class="ml-3 text-sm text-blue-800" x-text="item"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 flex justify-center">
                    <form :action="`/admin/applications/${selectedApp.id}/complete`" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="flex items-center bg-teal-500 hover:bg-teal-600 text-white font-bold px-8 py-3 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="checkedItems.length < checklistItems.length"
                        >
                            <x-heroicon-s-check-badge class="h-6 w-6 mr-2"/>
                            Selesaikan Proses
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
