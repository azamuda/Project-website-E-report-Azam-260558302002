<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <title>E-Report - Sistem Layanan Pengaduan Warga Modern</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="text-slate-800 antialiased min-h-screen flex flex-col relative selection:bg-brand-500 selection:text-white" x-data="reportApp()">

    <script id="ereport-bootstrap" type="application/json">@json($bootstrapData)</script>

    @include('ereport.partials.toasts')
    @include('ereport.partials.header')
    @include('ereport.partials.sidebar-admin')
    @include('ereport.partials.sidebar-warga')

    <main class="grow" :class="isLoggedIn && (role === 'admin' || role === 'warga') && currentPage !== 'landing' ? 'lg:ml-72' : ''">
        @include('ereport.partials.landing')
        @include('ereport.partials.auth-register')
        @include('ereport.partials.auth-login')
        @include('ereport.partials.warga-dashboard')
        @include('ereport.partials.warga-form')
        @include('ereport.partials.admin-dashboard')
        @include('ereport.partials.admin-pengaduan')
        @include('ereport.partials.admin-petugas')
        @include('ereport.partials.detail-pengaduan')
        @include('ereport.partials.profile')
    </main>

    @include('ereport.partials.footer')
    @include('ereport.partials.modals')

</body>
</html>
