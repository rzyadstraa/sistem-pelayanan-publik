{{-- resources/views/layouts/sidebar.blade.php --}}
@php
    $wargaMenus = [
        ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'warga.dashboard'],
        ['label' => 'Ajukan Permohonan', 'icon' => 'document-plus', 'route' => 'warga.applications.create'],
        ['label' => 'Riwayat Permohonan', 'icon' => 'clipboard-document-list', 'route' => 'warga.applications.index'],
        ['label' => 'Jadwal Pelayanan Online', 'icon' => 'calendar', 'route' => 'warga.schedules.index'], // was calendar-days
        ['label' => 'Download Hasil Layanan', 'icon' => 'arrow-down-tray', 'route' => 'warga.downloads.index'],
        ['label' => 'Contact', 'icon' => 'phone', 'route' => 'warga.contact'],
        ['label' => 'Beri Ulasan', 'icon' => 'star', 'route' => 'warga.reviews.index'],
        ['label' => 'Profil Saya', 'icon' => 'user-circle', 'route' => 'warga.profile'],
    ];

    $adminMenus = [
        ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'admin.dashboard'],
        ['label' => 'Permohonan Masuk', 'icon' => 'inbox-arrow-down', 'route' => 'admin.applications.incoming'],
        ['label' => 'Proses Permohonan', 'icon' => 'cog-6-tooth', 'route' => 'admin.applications.processing'], // was cog
        ['label' => 'Upload Hasil Layanan', 'icon' => 'arrow-up-tray', 'route' => 'admin.uploads.index'],
        ['label' => 'Ulasan Warga', 'icon' => 'star', 'route' => 'admin.reviews.index'],
        ['label' => 'Kelola Jenis Layanan', 'icon' => 'wrench-screwdriver', 'route' => 'admin.services.index'],
        ['label' => 'Jadwal Layanan Online', 'icon' => 'calendar', 'route' => 'admin.schedules.index'], // was calendar-days
        ['label' => 'Profil Petugas', 'icon' => 'user-circle', 'route' => 'admin.profile'],
    ];

    $menus = auth()->user()->role === 'ADMIN' ? $adminMenus : $wargaMenus;
@endphp

<aside class="bg-white border-r border-gray-200 w-64 min-h-screen">
    <nav class="p-4">
        <div class="space-y-2">
            @foreach ($menus as $menu)
                <a href="{{ route($menu['route']) }}"
                   class="w-full text-left px-4 py-3 rounded-lg transition-colors flex items-center space-x-3
                          {{ request()->routeIs($menu['route'].'*') ? 'bg-[#1565C0] text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    
                    {{-- Dynamic Heroicon --}}
                    <x-dynamic-component
                        :component="'heroicon-o-'.$menu['icon']"
                        class="h-6 w-6 flex-shrink-0"
                    />

                    <span class="font-medium">{{ $menu['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>
</aside>
