<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dalili') - Dalili</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    <input type="hidden" id="siteLang" value="{{ $lang }}">

    @auth
        @include('partials.chat-widget')
    @endauth

    <script>
        var API_BASE = '{{ url('/') }}/';
        var CSRF_TOKEN = '{{ csrf_token() }}';
    </script>
    <script src="{{ asset('js/main.js') }}"></script>
    @auth
    <script src="{{ asset('js/chat.js') }}"></script>
    @endauth
    @stack('scripts')
</body>
</html>
