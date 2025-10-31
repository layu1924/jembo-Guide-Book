@props(['active'])

@php
// Ini adalah class dasar untuk SEMUA link di sidebar
$baseClasses = 'flex items-center w-full px-6 h-14 text-left text-base font-medium text-black-600 hover:bg-gray-50 hover:text-gray-800 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out';

// Ini adalah class yang ditambahkan HANYA JIKA link sedang aktif
$activeClasses = $active
            ? 'text-red-600 border-l-4 border-red-600 bg-red-50 font-bold' // Style 'aktif' (Merah)
            : 'border-l-4 border-transparent'; // Style 'tidak aktif' (Transparan)
@endphp

<a {{ $attributes->merge(['class' => $baseClasses . ' ' . $activeClasses]) }}>
    {{ $slot }}
</a>