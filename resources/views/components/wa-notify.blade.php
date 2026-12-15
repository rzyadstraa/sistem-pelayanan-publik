{{-- Muncul setelah petugas mengubah status: pesan WA ke warga sudah disiapkan sesuai status --}}
@if (session('wa_notify'))
    <div {{ $attributes->merge(['class' => 'mb-6 -mt-3 flex flex-wrap items-center justify-between gap-3 rounded-md border border-green-200 bg-white px-4 py-3']) }}>
        <p class="text-sm text-gray-700">Kabari warga bahwa status permohonannya sudah berubah.</p>
        <a href="{{ session('wa_notify') }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
            <x-heroicon-o-chat-bubble-left-right class="h-5 w-5" />
            Kabari via WhatsApp
        </a>
    </div>
@endif
