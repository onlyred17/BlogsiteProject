<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- App & Auth Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite(['resources/css/auth.css'])
</head>
<body class="antialiased">
    <main class="auth-container">
        <section class="auth-card">
            {{ $slot }}
        </section>
    </main>
</body>
</html>
