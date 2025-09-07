<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @include('includes.seo')
    @include('includes.favicon')
    @if(config('app.env') == 'testing' || config('app.env') == 'production')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ env('GOOGLE_TAG_ID') }}"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', '{{ env('GOOGLE_TAG_ID') }}');
        </script>
    @endif


    <title>Brawijaya IVF</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
    @livewireStyles

    <style>
        .grecaptcha-badge { visibility: hidden !important; }
    </style>

    {!! RecaptchaV3::initJs() !!}
</head>

<body class="relative antialiased aos-anchor">
    <x-nav />

    <x-floating-phone />
        {{ $slot }}
    <x-footerLayout />

    @livewireScripts
    @vite('resources/js/app.js')

    @stack('scripts')

</body>

</html>
