<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul') - Klinik</title>
<script src="https://cdn.tailwindcss.com"></script>
<style type="text/tailwindcss">
    table{@apply w-full bg-white text-sm mb-6} th,td{@apply border p-2 text-left align-top} h2{@apply font-bold text-lg mb-2}
    input,select,textarea{@apply border rounded p-1 bg-white} button,.btn{@apply bg-teal-600 text-white rounded px-3 py-1 inline-block}
</style>
</head>
<body class="bg-slate-100">
@php($menu = [
    'admin' => ['admin.index' => 'Audit Log'],
    'pasien' => ['pasien.index' => 'Kunjungan Saya'],
    'resepsionis' => ['resepsionis.index' => 'Antrian', 'resepsionis.pasien.index' => 'Data Pasien', 'resepsionis.jadwal' => 'Jadwal & Ruangan', 'resepsionis.pembayaran' => 'Pembayaran'],
    'dokter' => ['dokter.index' => 'Antrian & Jadwal'],
    'apoteker' => ['apoteker.index' => 'Resep', 'apoteker.obat' => 'Stok Obat'],
][auth()->user()->role])
<div class="md:flex min-h-screen">
    <aside class="bg-blue-900 text-white p-4 md:w-56 print:hidden">
        <p class="font-bold mb-4">Klinik Sehat Bersama<br><span class="font-normal text-sm">{{ auth()->user()->username }} ({{ auth()->user()->role }})</span></p>
        @foreach ($menu as $route => $label)<a class="block py-1" href="{{ route($route) }}">{{ $label }}</a>@endforeach
        <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf<button>Logout</button></form>
    </aside>
    <main class="flex-1 p-4 overflow-x-auto">
        @if (session('sukses'))<p class="bg-green-100 p-2 mb-3 print:hidden">{{ session('sukses') }}</p>@endif
        @if ($errors->any())<ul class="bg-red-100 p-2 mb-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
        @yield('isi')
    </main>
</div>
</body>
</html>
