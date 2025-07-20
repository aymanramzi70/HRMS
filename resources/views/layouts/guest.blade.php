<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HRMS System') }}</title> {{-- تغيير اسم التطبيق --}}

    <!-- Primary Fonts (Inter from Google Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Apply Inter font and ensure Tailwind handles RTL direction --}}

<body class="font-inter text-gray-900 antialiased {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
    {{-- إضافة font-inter و text-align ديناميكي --}}
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div>
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>

        {{-- Language Switcher for Guest Pages (جديد) --}}
        <div
            class="mt-4 flex items-center space-x-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse space-x-reverse' : '' }}">
            <a href="{{ route('lang.switch', 'en') }}" class="text-sm text-gray-700 underline mx-2">English</a>
            <span class="text-gray-400">|</span>
            <a href="{{ route('lang.switch', 'ar') }}" class="text-sm text-gray-700 underline mx-2">العربية</a>
        </div>
    </div>
</body>

</html>
