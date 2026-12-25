<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'DarRif')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @auth
        <meta name="presence" content="{{ route('presence.touch') }}" data-token="{{ csrf_token() }}">
    @endauth
</head>

<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>
 <x-footer />
    {{-- @include('components.footer') --}}

</body>

</html>