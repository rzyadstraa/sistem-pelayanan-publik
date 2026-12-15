<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
        <title>{{ config('app.name', 'GEBOG SIPP') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{-- Latar belakang abu-abu yang menengahkan semua konten --}}
        <div class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
            
            {{-- Kotak putih untuk form login --}}
            <div class="w-full sm:max-w-md bg-white shadow-md rounded-lg p-8">
                
                {{-- Logo di Tengah --}}
                <div class="text-center mb-8">
                    <a href="{{ route('home') }}" class="inline-block mb-4">
                        <x-application-logo class="w-24 h-24 mx-auto" />
                    </a>
                    {{-- Judul di bawah logo akan diambil dari file login.blade.php --}}
                </div>
                
                {{-- Di sinilah konten dari login.blade.php akan dimasukkan --}}
                {{ $slot }}

            </div>
        </div>
    </body>
</html>