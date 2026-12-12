<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'Masjid Al-Ghifari')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white antialiased">

    <main class="mx-auto min-h-screen w-full max-w-[430px] overflow-x-hidden bg-white">
        @yield('content')
    </main>

</body>
</html>
