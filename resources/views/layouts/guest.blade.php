<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'GEBOG SIPP') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{-- Latar belakang abu-abu yang menengahkan semua konten --}}
        <div class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
            
            {{-- Kotak putih untuk form login --}}
            <div class="w-full sm:max-w-md bg-white shadow-md rounded-lg p-8">
                
                {{-- Logo Lingkaran di Tengah --}}
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-[#1565C0] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 2L2 7V10C2 16 6 20.9 12 22C18 20.9 22 16 22 10V7L12 2Z"/>
                        </svg>
                    </div>
                    {{-- Judul di bawah logo akan diambil dari file login.blade.php --}}
                </div>
                
                {{-- Di sinilah konten dari login.blade.php akan dimasukkan --}}
                {{ $slot }}

            </div>
        </div>
    </body>
</html>