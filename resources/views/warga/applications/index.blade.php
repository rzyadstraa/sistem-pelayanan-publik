<x-app-layout>
    <style>[x-cloak]{display:none!important}</style>

    <div
        x-data="{
            showDetail:false,
            app:{},
            open(raw){
                try{
                    this.app = typeof raw==='string' ? JSON.parse(raw) : raw;
                    this.showDetail = true;
                }catch(e){ console.error('Parse payload gagal', e); }
            }
        }"
        class="p-6 bg-gray-50"
    >
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Riwayat Permohonan</h1>
            <p class="text-gray-600">Lihat semua permohonan yang pernah Anda ajukan</p>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <x-flash-error />

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    {{-- header biru --}}
                    <thead class="bg-[#1565C0] text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Jenis Layanan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">SLA</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($applications as $app)
                            @php
                                // Alasan penolakan diambil dari catatan riwayat status terakhir ke DITOLAK
                                $rejectReason = $app->status === 'DITOLAK'
                                    ? \Illuminate\Support\Str::after(
                                        (string) $app->statusHistory->where('to_status', 'DITOLAK')->sortByDesc('tanggal')->first()?->catatan,
                                        'Alasan: '
                                      )
                                    : null;

                                $badge = match($app->status){
                                    'MENUNGGU_VERIFIKASI' => ['Menunggu Verifikasi','bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200'],
                                    'DIPROSES'            => ['Diproses','bg-blue-50 text-blue-600 ring-1 ring-blue-200'],
                                    'SELESAI'             => ['Selesai','bg-green-50 text-green-700 ring-1 ring-green-200'],
                                    'DITOLAK'             => ['Ditolak','bg-red-50 text-red-600 ring-1 ring-red-200'],
                                    default               => [$app->status,'bg-gray-50 text-gray-600 ring-1 ring-gray-200'],
                                };

                                // payload aman untuk Alpine (cukup field yang perlu)
                                $payload = [
                                    'id'      => $app->id,
                                    'tanggal' => (string) $app->tanggal,
                                    'status'  => $app->status,
                                    'service' => [
                                        'nama'     => $app->service->nama ?? '-',
                                        'sla_hari' => (int) ($app->service->sla_hari ?? 0),
                                    ],
                                    // dokumen: dibuka lewat route privat (cek pemilik)
                                    'documents' => ($app->documents ?? collect())->map(fn($d)=>[
                                        'id' => $d->id,
                                        'nama_dokumen' => $d->nama_dokumen ?? 'Dokumen',
                                        'file_path'    => $d->file_path,
                                        'url'          => $d->url,
                                    ])->values(),
                                    // riwayat status
                                    'status_history' => ($app->statusHistory ?? collect())
                                        ->sortBy('tanggal')
                                        ->map(fn($h)=>[
                                            'id'          => $h->id,
                                            'from_status' => $h->from_status,
                                            'to_status'   => $h->to_status,
                                            'catatan'     => $h->catatan,
                                            'tanggal'     => (string) $h->tanggal,
                                        ])->values(),
                                    // url hapus
                                    'delete_url' => route('warga.applications.destroy', $app),
                                ];
                            @endphp

                            <tr class="odd:bg-white even:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{ \Carbon\Carbon::parse($app->tanggal)->isoFormat('D/M/YYYY') }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-gray-900">{{ $app->service->nama ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $app->service->kode ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $badge[1] }}">
                                        {{ $badge[0] }}
                                    </span>
                                    @if ($app->status === 'DITOLAK' && $rejectReason)
                                        <p class="mt-1 max-w-xs whitespace-normal text-xs text-red-600">Alasan: {{ $rejectReason }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{ (int)($app->service->sla_hari ?? 0) }} hari kerja
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button type="button"
                                            class="text-blue-600 hover:underline"
                                            @click="open($event.currentTarget.dataset.app)"
                                            data-app='@json($payload)'>
                                        Detail
                                    </button>
                                    @if ($app->status === 'DITOLAK')
                                        <a href="{{ route('warga.applications.create', ['service' => $app->service_id]) }}"
                                           class="ml-3 font-semibold text-[#1565C0] hover:underline">Ajukan Ulang</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    Anda belum pernah mengajukan permohonan.
                                    <a href="{{ route('warga.applications.create') }}" class="text-blue-600 hover:underline ml-1">Ajukan sekarang</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MODAL DETAIL --}}
        <div x-show="showDetail" x-transition.opacity x-cloak
             class="fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/60 p-4"
             @keydown.escape.window="showDetail=false">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl overflow-hidden">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Detail Permohonan</h3>
                    <button class="text-gray-400 hover:text-gray-600" @click="showDetail=false">
                        <x-heroicon-o-x-mark class="w-6 h-6"/>
                    </button>
                </div>

                <div class="p-6 space-y-8 max-h-[70vh] overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-500 text-sm">Tanggal Pengajuan</p>
                            <p class="font-semibold text-gray-900" x-text="new Date(app.tanggal).toLocaleDateString('id-ID')"></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Status</p>
                            <span class="inline-flex mt-1 px-3 py-1 rounded-full text-xs font-semibold"
                                  :class="{
                                    'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200': app.status==='MENUNGGU_VERIFIKASI',
                                    'bg-blue-50 text-blue-600 ring-1 ring-blue-200': app.status==='DIPROSES',
                                    'bg-green-50 text-green-700 ring-1 ring-green-200': app.status==='SELESAI',
                                    'bg-red-50 text-red-600 ring-1 ring-red-200': app.status==='DITOLAK'
                                  }"
                                  x-text="app.status==='MENUNGGU_VERIFIKASI' ? 'Menunggu Verifikasi' :
                                         app.status==='DIPROSES' ? 'Diproses' :
                                         app.status==='SELESAI' ? 'Selesai' :
                                         app.status==='DITOLAK' ? 'Ditolak' : app.status"></span>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Jenis Layanan</p>
                            <p class="font-semibold text-gray-900" x-text="app.service?.nama || '-'"></p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">SLA</p>
                            <p class="font-semibold text-gray-900"><span x-text="(app.service?.sla_hari || 0)+' hari kerja'"></span></p>
                        </div>
                    </div>

                    {{-- Dokumen --}}
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Dokumen yang Diupload</h4>
                        <template x-if="!app.documents || app.documents.length===0">
                            <div class="text-gray-500 text-sm">Tidak ada dokumen.</div>
                        </template>
                        <template x-for="doc in (app.documents || [])" :key="doc.id">
                            <div class="mb-3 rounded-md bg-gray-50 border border-gray-200 p-3">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-gray-800 font-medium truncate" x-text="doc.nama_dokumen || 'Dokumen'"></p>
                                        <p class="text-xs text-gray-500 break-all">
                                            File:
                                            <a class="text-blue-600 hover:underline"
                                               :href="doc.url || '#'"
                                               target="_blank"
                                               x-text="(doc.file_path || '').split('/').pop()"></a>
                                        </p>
                                    </div>
                                    <a class="inline-flex items-center px-3 py-2 rounded-md text-sm font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100"
                                       :href="doc.url || '#'"
                                       target="_blank">
                                        <x-heroicon-o-arrow-top-right-on-square class="w-5 h-5 mr-1"/>
                                        Buka
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Riwayat Status --}}
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Riwayat Status</h4>
                        <template x-if="!app.status_history || app.status_history.length===0">
                            <p class="text-gray-500 text-sm">Belum ada riwayat status.</p>
                        </template>
                        <div class="space-y-5">
                            <template x-for="item in (app.status_history || []).sort((a,b)=> new Date(a.tanggal) - new Date(b.tanggal))" :key="item.id">
                                <div class="flex items-start gap-3">
                                    <div class="w-1.5 h-6 bg-[#1565C0] rounded"></div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900"
                                           x-text="(item.from_status ? (item.from_status+' → ') : '') + (item.to_status || '-')"></p>
                                        <p class="text-sm text-gray-700" x-text="item.catatan || ''"></p>
                                    </div>
                                    <div class="text-xs text-gray-500 min-w-[90px] text-right"
                                         x-text="new Date(item.tanggal).toLocaleDateString('id-ID')"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Footer: Hapus + Tutup --}}
                <div class="px-6 py-4 bg-gray-50 flex items-center justify-between">
                    <template x-if="app.status==='MENUNGGU_VERIFIKASI'">
                        <form :action="app.delete_url" method="POST"
                              onsubmit="return confirm('Hapus permohonan ini? Tindakan tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                                <x-heroicon-o-trash class="w-5 h-5 mr-2"/> Hapus Permohonan
                            </button>
                        </form>
                    </template>

                    <button class="ml-auto inline-flex items-center px-5 py-2.5 rounded-lg bg-gray-600 text-white hover:bg-gray-700"
                            @click="showDetail=false">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
        {{-- /MODAL --}}
    </div>
</x-app-layout>
