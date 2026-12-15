{{-- Pesan gagal: session('error') dan error validasi form --}}
@if (session('error') || $errors->any())
    <div {{ $attributes->merge(['class' => 'mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md']) }}>
        <p class="font-bold">Gagal</p>
        @if (session('error'))
            <p>{{ session('error') }}</p>
        @endif
        @foreach ($errors->all() as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>
@endif
