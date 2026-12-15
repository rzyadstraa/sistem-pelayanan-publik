<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GEBOG SIPP - Sistem Informasi Pelayanan Publik Kecamatan Gebog, Kabupaten Kudus. Ajukan dan pantau permohonan layanan secara online.">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <title>GEBOG SIPP - Pelayanan Publik Kecamatan Gebog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased text-gray-900 bg-white">

@php
    $dashboardUrl = null;
    if (auth()->check()) {
        $dashboardUrl = auth()->user()->role === 'ADMIN'
            ? route('admin.dashboard')
            : route('warga.dashboard');
    }

    $waUrl = 'https://wa.me/628123456789?text=' . urlencode('Halo, saya ingin konsultasi mengenai layanan di Kecamatan Gebog.');
@endphp

{{-- ===================== NAVBAR ===================== --}}
<header x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-100">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="#beranda" class="flex items-center gap-3">
            <x-application-logo class="w-11 h-11" />
            <span class="leading-tight">
                <span class="block font-bold text-[#1565C0]">GEBOG SIPP</span>
                <span class="block text-[11px] text-gray-500">Kecamatan Gebog</span>
            </span>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
            <a href="#layanan" class="hover:text-[#1565C0]">Layanan</a>
            <a href="#alur" class="hover:text-[#1565C0]">Alur Pengajuan</a>
            <a href="#fitur" class="hover:text-[#1565C0]">Fitur</a>
            <a href="#kontak" class="hover:text-[#1565C0]">Kontak</a>
        </div>

        <div class="hidden md:flex items-center gap-3">
            @if ($dashboardUrl)
                <a href="{{ $dashboardUrl }}" class="px-4 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-sm font-semibold">Buka Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-[#1565C0] hover:bg-blue-50">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-[#1565C0] hover:bg-[#0D47A1] text-white text-sm font-semibold">Daftar</a>
            @endif
        </div>

        <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100" aria-label="Buka menu">
            <x-heroicon-o-bars-3 x-show="!open" class="w-6 h-6" />
            <x-heroicon-o-x-mark x-show="open" x-cloak class="w-6 h-6" />
        </button>
    </nav>

    <div x-show="open" x-cloak @click="open = false" class="md:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-1 text-sm font-medium">
        <a href="#layanan" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Layanan</a>
        <a href="#alur" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Alur Pengajuan</a>
        <a href="#fitur" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Fitur</a>
        <a href="#kontak" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Kontak</a>
        <div class="pt-3 flex gap-2">
            @if ($dashboardUrl)
                <a href="{{ $dashboardUrl }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-[#1565C0] text-white font-semibold">Buka Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-lg border border-[#1565C0] text-[#1565C0] font-semibold">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-[#1565C0] text-white font-semibold">Daftar</a>
            @endif
        </div>
    </div>
</header>

<main>
    {{-- ===================== HERO ===================== --}}
    <section id="beranda" class="relative overflow-hidden pt-28 pb-20 lg:pt-36 lg:pb-28 bg-gradient-to-br from-[#0D47A1] via-[#1565C0] to-[#1976D2] text-white">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-32 -left-20 w-80 h-80 rounded-full bg-[#009688]/20"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-medium tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Layanan online dapat diakses 24/7
                </span>
                <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold leading-tight">
                    Urus Layanan Kecamatan<br class="hidden sm:block"> Tanpa Harus Antre
                </h1>
                <p class="mt-5 text-lg text-blue-100 max-w-xl">
                    GEBOG SIPP adalah Sistem Informasi Pelayanan Publik Kecamatan Gebog, Kabupaten Kudus.
                    Ajukan permohonan, unggah dokumen, pantau status, dan unduh hasil layanan dari satu tempat.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    @if ($dashboardUrl)
                        <a href="{{ $dashboardUrl }}" class="inline-flex justify-center items-center gap-2 px-6 py-3 rounded-lg bg-white text-[#1565C0] font-semibold hover:bg-blue-50">
                            Buka Dashboard <x-heroicon-o-arrow-right class="w-5 h-5" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex justify-center items-center gap-2 px-6 py-3 rounded-lg bg-white text-[#1565C0] font-semibold hover:bg-blue-50">
                            Ajukan Permohonan <x-heroicon-o-arrow-right class="w-5 h-5" />
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-6 py-3 rounded-lg border border-white/40 font-semibold hover:bg-white/10">
                            Saya sudah punya akun
                        </a>
                    @endif
                </div>
            </div>

            {{-- Ilustrasi: kartu pelacakan permohonan --}}
            <div class="hidden lg:block">
                <div class="bg-white text-gray-900 rounded-2xl shadow-2xl p-6 max-w-md ml-auto">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Permohonan</p>
                            <p class="font-semibold">Kartu Keluarga</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">DIPROSES</span>
                    </div>
                    <ol class="mt-6 space-y-5">
                        <li class="flex gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-full bg-emerald-500 text-white flex items-center justify-center"><x-heroicon-s-check class="w-4 h-4" /></span>
                            <div><p class="text-sm font-medium">Permohonan dikirim</p><p class="text-xs text-gray-500">Dokumen pendukung diunggah</p></div>
                        </li>
                        <li class="flex gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-full bg-emerald-500 text-white flex items-center justify-center"><x-heroicon-s-check class="w-4 h-4" /></span>
                            <div><p class="text-sm font-medium">Diverifikasi petugas</p><p class="text-xs text-gray-500">Berkas dinyatakan lengkap</p></div>
                        </li>
                        <li class="flex gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-full bg-[#1565C0] text-white flex items-center justify-center"><x-heroicon-s-arrow-path class="w-4 h-4" /></span>
                            <div><p class="text-sm font-medium">Sedang diproses</p><p class="text-xs text-gray-500">Target selesai sesuai SLA layanan</p></div>
                        </li>
                        <li class="flex gap-3 opacity-50">
                            <span class="w-7 h-7 shrink-0 rounded-full border-2 border-gray-300"></span>
                            <div><p class="text-sm font-medium">Selesai &amp; siap diunduh</p><p class="text-xs text-gray-500">Dokumen hasil tersedia</p></div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== LAYANAN ===================== --}}
    <section id="layanan" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-sm font-semibold text-[#009688] uppercase tracking-wider">Jenis Layanan</p>
                <h2 class="mt-2 text-3xl font-bold">Layanan yang bisa diajukan online</h2>
                <p class="mt-3 text-gray-600">Setiap layanan punya target waktu penyelesaian (SLA) yang jelas, jadi Anda tahu kapan dokumen selesai.</p>
            </div>

            @if ($services->isNotEmpty())
                <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($services as $service)
                        <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                            <div class="flex items-start justify-between gap-4">
                                <span class="w-12 h-12 rounded-lg bg-blue-50 text-[#1565C0] flex items-center justify-center">
                                    <x-heroicon-o-document-text class="w-6 h-6" />
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-[#00695C] bg-teal-50 px-2.5 py-1 rounded-full">
                                    <x-heroicon-o-clock class="w-3.5 h-3.5" />
                                    {{ $service->sla_hari }} hari kerja
                                </span>
                            </div>
                            <p class="mt-4 text-xs font-semibold text-gray-400">{{ $service->kode }}</p>
                            <h3 class="font-semibold text-lg">{{ $service->nama }}</h3>
                            @if ($service->deskripsi)
                                <p class="mt-2 text-sm text-gray-600">{{ $service->deskripsi }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-12 text-center text-gray-500">Daftar layanan akan segera tersedia.</p>
            @endif
        </div>
    </section>

    {{-- ===================== ALUR ===================== --}}
    <section id="alur" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-sm font-semibold text-[#009688] uppercase tracking-wider">Alur Pengajuan</p>
                <h2 class="mt-2 text-3xl font-bold">Empat langkah, dari rumah</h2>
            </div>

            @php
                $steps = [
                    ['icon' => 'heroicon-o-user-plus',        'title' => 'Daftar akun',         'text' => 'Buat akun dengan NIK Anda, lalu lengkapi profil.'],
                    ['icon' => 'heroicon-o-document-arrow-up', 'title' => 'Ajukan permohonan',   'text' => 'Pilih jenis layanan dan unggah dokumen pendukung.'],
                    ['icon' => 'heroicon-o-magnifying-glass',  'title' => 'Pantau status',       'text' => 'Lihat status dan jadwal permohonan kapan saja.'],
                    ['icon' => 'heroicon-o-arrow-down-tray',   'title' => 'Unduh hasil',         'text' => 'Dokumen hasil layanan bisa dilihat dan diunduh.'],
                ];
            @endphp

            <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($steps as $i => $step)
                    <div class="relative text-center">
                        <div class="mx-auto w-16 h-16 rounded-2xl bg-[#1565C0] text-white flex items-center justify-center shadow-lg shadow-blue-200">
                            <x-dynamic-component :component="$step['icon']" class="w-8 h-8" />
                        </div>
                        <span class="absolute top-0 left-1/2 ml-6 -mt-2 w-6 h-6 rounded-full bg-[#009688] text-white text-xs font-bold flex items-center justify-center">{{ $i + 1 }}</span>
                        <h3 class="mt-5 font-semibold text-lg">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Status permohonan --}}
            <div class="mt-16 bg-gray-50 rounded-2xl p-6 sm:p-8">
                <h3 class="font-semibold text-center">Arti status permohonan Anda</h3>
                <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                    <div class="bg-white rounded-lg p-4 border-l-4 border-yellow-400">
                        <p class="font-semibold text-yellow-700">Menunggu Verifikasi</p>
                        <p class="mt-1 text-gray-600">Berkas sedang dicek petugas.</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 border-l-4 border-blue-500">
                        <p class="font-semibold text-blue-700">Diproses</p>
                        <p class="mt-1 text-gray-600">Berkas lengkap, dokumen sedang dibuat.</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 border-l-4 border-emerald-500">
                        <p class="font-semibold text-emerald-700">Selesai</p>
                        <p class="mt-1 text-gray-600">Dokumen hasil siap dilihat atau diunduh.</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 border-l-4 border-red-500">
                        <p class="font-semibold text-red-700">Ditolak</p>
                        <p class="mt-1 text-gray-600">Disertai alasan, agar bisa diperbaiki.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FITUR ===================== --}}
    <section id="fitur" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-sm font-semibold text-[#009688] uppercase tracking-wider">Fitur</p>
                <h2 class="mt-2 text-3xl font-bold">Satu sistem untuk warga dan petugas</h2>
            </div>

            <div class="mt-12 grid lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-11 h-11 rounded-lg bg-blue-50 text-[#1565C0] flex items-center justify-center"><x-heroicon-o-users class="w-6 h-6" /></span>
                        <h3 class="text-xl font-semibold">Untuk Warga</h3>
                    </div>
                    <ul class="mt-6 space-y-3 text-gray-700">
                        @foreach ([
                            'Masuk dengan username atau NIK',
                            'Ajukan permohonan dan unggah dokumen pendukung',
                            'Lihat riwayat, status, dan jadwal permohonan',
                            'Unduh dokumen hasil layanan',
                            'Beri ulasan setelah permohonan selesai',
                        ] as $item)
                            <li class="flex gap-3"><x-heroicon-s-check-circle class="w-5 h-5 shrink-0 text-[#1565C0]" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-11 h-11 rounded-lg bg-teal-50 text-[#009688] flex items-center justify-center"><x-heroicon-o-building-office-2 class="w-6 h-6" /></span>
                        <h3 class="text-xl font-semibold">Untuk Petugas</h3>
                    </div>
                    <ul class="mt-6 space-y-3 text-gray-700">
                        @foreach ([
                            'Ringkasan permohonan di dashboard',
                            'Verifikasi, setujui, atau tolak permohonan dengan alasan',
                            'Kelola jenis layanan dan target waktu (SLA)',
                            'Atur jadwal dan unggah dokumen hasil',
                            'Pantau ulasan warga untuk perbaikan layanan',
                        ] as $item)
                            <li class="flex gap-3"><x-heroicon-s-check-circle class="w-5 h-5 shrink-0 text-[#009688]" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== KONTAK ===================== --}}
    <section id="kontak" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-3 text-center max-w-2xl mx-auto mb-6">
                <p class="text-sm font-semibold text-[#009688] uppercase tracking-wider">Kontak</p>
                <h2 class="mt-2 text-3xl font-bold">Butuh bantuan?</h2>
                <p class="mt-3 text-gray-600">Petugas kami siap membantu pada jam layanan kantor.</p>
            </div>

            <div class="rounded-xl border border-gray-100 p-6">
                <x-heroicon-o-building-office class="w-7 h-7 text-[#1565C0]" />
                <h3 class="mt-4 font-semibold">Kantor Kecamatan Gebog</h3>
                <p class="mt-2 text-sm text-gray-600">Jl. Rahtawu Raya No. 2, Gondosari<br>Gebog, Kudus, Jawa Tengah 59333</p>
            </div>

            <div class="rounded-xl border border-gray-100 p-6">
                <x-heroicon-o-clock class="w-7 h-7 text-[#1565C0]" />
                <h3 class="mt-4 font-semibold">Jam Layanan Kantor</h3>
                <dl class="mt-2 text-sm text-gray-600 space-y-1">
                    <div class="flex justify-between"><dt>Senin - Kamis</dt><dd>08:00 - 16:00 WIB</dd></div>
                    <div class="flex justify-between"><dt>Jumat</dt><dd>08:00 - 11:00 WIB</dd></div>
                    <div class="flex justify-between"><dt>Sabtu - Minggu</dt><dd>Tutup</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-gray-100 p-6">
                <x-heroicon-o-chat-bubble-left-right class="w-7 h-7 text-[#1565C0]" />
                <h3 class="mt-4 font-semibold">WhatsApp &amp; Email</h3>
                <p class="mt-2 text-sm text-gray-600">+62 812-3456-7890<br>kec.gebog@gmail.com</p>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-800">
                    Chat via WhatsApp <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== CTA ===================== --}}
    @unless ($dashboardUrl)
        <section class="pb-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-gradient-to-r from-[#1565C0] to-[#009688] text-white p-10 text-center">
                    <h2 class="text-2xl sm:text-3xl font-bold">Siap mengajukan permohonan?</h2>
                    <p class="mt-3 text-blue-50">Daftar gratis dengan NIK Anda dan ajukan layanan pertama hari ini.</p>
                    <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-white text-[#1565C0] font-semibold hover:bg-blue-50">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="px-6 py-3 rounded-lg border border-white/50 font-semibold hover:bg-white/10">Masuk</a>
                    </div>
                </div>
            </div>
        </section>
    @endunless
</main>

{{-- ===================== FOOTER ===================== --}}
<footer class="bg-gray-900 text-gray-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm">
        <p>Melayani Masyarakat dengan Hati, Cepat, dan Tepat</p>
        <p>&copy; {{ date('Y') }} Kecamatan Gebog, Kabupaten Kudus</p>
    </div>
</footer>

</body>
</html>
