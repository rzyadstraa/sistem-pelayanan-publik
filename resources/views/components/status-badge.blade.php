@props(['status'])

@php
    $baseClasses = 'inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold';
    $colorClasses = '';

    switch ($status) {
        case 'SELESAI':
            $colorClasses = 'bg-green-100 text-green-800';
            break;
        case 'DIPROSES':
            $colorClasses = 'bg-indigo-100 text-indigo-800';
            break;
        case 'MENUNGGU_VERIFIKASI':
            $colorClasses = 'bg-yellow-100 text-yellow-800';
            break;
        case 'DITOLAK':
            $colorClasses = 'bg-red-100 text-red-800';
            break;
        default:
            $colorClasses = 'bg-gray-100 text-gray-800';
    }

    // Format label jadi Title Case
    $label = ucwords(strtolower(str_replace('_', ' ', $status)));
@endphp

<span class="{{ $baseClasses }} {{ $colorClasses }}">
    {{ $label }}
</span>
