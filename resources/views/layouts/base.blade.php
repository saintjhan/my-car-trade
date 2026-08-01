@props(['bodyClass' => '', 'title' => 'Jhan Delos Santos'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/x-icon" href="{{ asset('/assets/images/jce-logo.png') }}">
    <title>{{ config('app.name', 'Car Selling Website') }} | {{ $title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|fraunces:500,600,700&display=swap"
        rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body @if ($bodyClass) class="{{ $bodyClass }}" @endif>
    {{-- content render here --}}
    {{ $slot }}

    @auth
        <x-verify-email-modal />
    @else
        <x-login-required-modal />
    @endauth
</body>

</html>
