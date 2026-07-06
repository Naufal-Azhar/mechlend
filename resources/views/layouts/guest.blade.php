<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MechaLend')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-950 text-slate-100">
    <div class="w-full max-w-md p-6">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-cyan-400">MechaLend</h1>
            <p class="text-slate-400 text-sm mt-1">Sistem Peminjaman Alat Lab Mekatronika</p>
        </div>
        @yield('content')
    </div>
</body>
</html>
