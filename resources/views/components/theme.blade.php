{{-- Font, warna, dan gaya dasar. Dimuat dari CDN sehingga tidak perlu build. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: { extend: {
            colors: {
                primary: { DEFAULT: '#0F766E', dark: '#115E59', soft: '#F0FDFA' },
                secondary: '#2563EB', surface: '#FFFFFF', canvas: '#F8FAFC',
                ink: '#1E293B', muted: '#64748B',
                success: '#16A34A', warning: '#F59E0B', danger: '#DC2626',
            },
            fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
        } },
    };
</script>
<style type="text/tailwindcss">
    [x-cloak] { display: none !important; }

    /* Gaya dasar isi halaman. Class utility tetap bisa menimpanya. */
    main h2 { @apply mb-3 text-base font-semibold text-ink; }
    main p { @apply leading-relaxed; }
    main label { @apply text-sm font-medium text-ink; }
    main input:not([type=checkbox]):not([type=radio]), main select, main textarea {
        @apply min-h-[42px] max-w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-ink
               focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20;
    }
    main button, main .btn {
        @apply inline-flex min-h-[40px] items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white
               transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/30;
    }
    main button[value="Batal"], main button[value="Ditolak"] { @apply bg-white text-danger ring-1 ring-inset ring-red-200 hover:bg-red-50; }
    main button[value="Menunggu"] { @apply bg-white text-ink ring-1 ring-inset ring-slate-300 hover:bg-slate-50; }
    main a.underline { @apply font-semibold text-secondary; text-decoration-line: none; }
    main a.underline:hover { text-decoration-line: underline; }
    main table { @apply mb-6 w-full border-separate border-spacing-0 overflow-hidden rounded-xl border border-slate-200 bg-white text-sm shadow-sm; }
    main th { @apply border-b border-slate-200 bg-slate-50 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-muted; }
    main td { @apply border-b border-slate-100 px-4 py-3 text-left align-middle; }
    main tr:last-child > td { @apply border-b-0; }

    form[aria-busy="true"] button { @apply pointer-events-none opacity-60; }

    /* Layar kecil: tabel bisa digeser ke samping. */
    @media screen and (max-width: 767px) {
        main table { display: block; overflow-x: auto; white-space: nowrap; }
        main form.flex { flex-wrap: wrap; }
        main form.flex > select, main form.flex > input { flex: 1 1 100%; min-width: 0; }
    }
</style>
<script defer src="https://cdn.jsdelivr.net/npm/lucide@0.460.0/dist/umd/lucide.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => window.lucide?.createIcons());
    // Loading state: cegah kirim ganda. Tombol tidak di-disable agar name/value tetap terkirim.
    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        if (e.target.getAttribute('aria-busy') === 'true') return e.preventDefault();
        e.target.setAttribute('aria-busy', 'true');
    });
    window.addEventListener('pageshow', () => document.querySelectorAll('form[aria-busy]').forEach((f) => f.removeAttribute('aria-busy')));
</script>
