@props(['judul' => null])
<section {{ $attributes->class('rounded-xl border border-slate-200 bg-white p-5 shadow-sm') }}>
    @if ($judul)<h2 class="mb-4 text-base font-semibold">{{ $judul }}</h2>@endif
    {{ $slot }}
</section>
