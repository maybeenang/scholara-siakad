<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scholara · Ruang akademik</title>
    <link rel="preconnect" href="https://fonts.bunny.net"><link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js']) @livewireStyles
</head>
<body class="font-sans antialiased scholara-body">
    @include('layouts.app-header')
    <div class="scholara-shell">
        @include('layouts.app-sidebar')
        <main class="scholara-main">{{ $slot }}</main>
    </div>
    @livewireScripts @stack('scripts')
</body>
</html>
