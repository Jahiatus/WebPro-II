@if (session('sukses'))
    <div x-data="{ tampil: true }" x-show="tampil" x-transition role="status" class="mb-4 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800 print:hidden">
        <i data-lucide="check-circle" class="h-5 w-5 shrink-0 text-success"></i>
        <span class="flex-1">{{ session('sukses') }}</span>
        <span role="button" tabindex="0" @click="tampil = false" @keydown.enter="tampil = false" class="cursor-pointer" aria-label="Tutup"><i data-lucide="x" class="h-4 w-4"></i></span>
    </div>
@endif
@if ($errors->any())
    <div role="alert" class="mb-4 flex gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 print:hidden">
        <i data-lucide="alert-circle" class="h-5 w-5 shrink-0 text-danger"></i>
        <ul class="space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
