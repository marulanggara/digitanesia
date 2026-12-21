<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $metaTitle ??= setting('site.title', setting('site.name'));
        $metaDescription ??= setting('site.description');
        $metaImage ??= media(setting('hero.image'));
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    @if ($metaImage)<meta property="og:image" content="{{ url($metaImage) }}">@endif
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="{{ media(setting('site.favicon')) ?: asset('img/logo/12-blok-ikon-warna.svg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@500;700&family=Figtree:wght@400;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>
    @include('partials.header')
    <main id="main">@yield('content')</main>
    @include('partials.footer')
    <a class="top" href="#top" aria-label="Back to top">↑</a>
    @include('partials.cookie-notice')
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
