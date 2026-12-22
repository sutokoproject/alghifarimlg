<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'Masjid Al-Ghifari')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-alghifari-putih.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-putih.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white antialiased">

    <main class="mx-auto min-h-screen w-full max-w-[430px] overflow-x-hidden bg-white">
        @yield('content')
    </main>

</body>
</html>