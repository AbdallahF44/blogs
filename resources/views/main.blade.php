<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('components.layouts.header')
</head>

<body class="min-h-screen font-sans antialiased bg-base-200">

    @include('components.layouts.nav')


    {{-- MAIN --}}
    <x-main>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-main>

    {{--  TOAST area --}}
    <x-toast />
</body>

</html>
