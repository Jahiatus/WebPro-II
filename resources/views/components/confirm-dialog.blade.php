{{-- Pemakaian: <form ... data-confirm="Batalkan antrian ini?"> --}}
<div x-data="{ buka: false, pesan: '', form: null, tombol: null, disetujui: false }"
     @submit.window.capture="
        if (!$event.target.dataset.confirm) return;
        if (disetujui) { disetujui = false; return; }
        $event.preventDefault();
        form = $event.target; tombol = $event.submitter; pesan = form.dataset.confirm; buka = true;
     "
     @keydown.escape.window="buka = false">
    <div x-cloak x-show="buka" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
        <div role="alertdialog" aria-modal="true" @click.outside="buka = false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <h2 class="text-base font-bold">Konfirmasi</h2>
            <p class="mt-2 text-sm text-muted" x-text="pesan"></p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" @click="buka = false" class="min-h-[40px] rounded-lg px-4 text-sm font-semibold ring-1 ring-inset ring-slate-300">Batal</button>
                <button type="button" @click="buka = false; disetujui = true; form.requestSubmit(tombol)" class="min-h-[40px] rounded-lg bg-primary px-4 text-sm font-semibold text-white">Ya, lanjutkan</button>
            </div>
        </div>
    </div>
</div>
