<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Klinik Sehat Bersama</title>
    <x-theme />
</head>
<body x-data="{ menu: false }" class="min-h-screen bg-canvas font-sans text-ink antialiased print:bg-white">
    @php($judul = trim($__env->yieldContent('judul')))
    <x-sidebar />
    <div class="lg:pl-64 print:pl-0">
        {{-- yieldContent sudah di-escape oleh Blade, jadi dikembalikan dulu agar tidak dobel. --}}
        <x-navbar :judul="html_entity_decode($judul, ENT_QUOTES)" />
        <main class="mx-auto max-w-7xl p-4 lg:p-8 print:p-0">
            <x-flash />
            @yield('isi')
        </main>
    </div>
    <x-confirm-dialog />
</body>
</html>
