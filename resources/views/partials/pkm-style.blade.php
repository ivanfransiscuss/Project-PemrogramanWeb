{{-- Tailwind CDN khusus halaman PKM Match dan To-Do. Preflight dimatikan supaya gaya layout utama tidak terganggu. --}}
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = { corePlugins: { preflight: false } };
</script>
<style>
    :where(.pkm-tw) *,
    :where(.pkm-tw) *::before,
    :where(.pkm-tw) *::after { box-sizing: border-box; border: 0 solid #e5e7eb; }
    :where(.pkm-tw) button { cursor: pointer; font-family: inherit; }
    :where(.pkm-tw) input,
    :where(.pkm-tw) select,
    :where(.pkm-tw) textarea { font-family: inherit; font-size: 100%; }
    :where(.pkm-tw) h1,
    :where(.pkm-tw) h2,
    :where(.pkm-tw) p { margin: 0; }
    :where(.pkm-tw) ul { list-style: none; margin: 0; padding: 0; }
    :where(.pkm-tw) a { color: inherit; text-decoration: none; }

    /* Dropdown: panah sendiri dengan jarak dari tepi kanan */
    .pkm-tw select {
        -webkit-appearance: none;
        appearance: none;
        background-color: #fff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 8l5 5 5-5'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1rem 1rem;
        padding-right: 2.25rem;
        min-width: 8.5rem;
        max-width: 100%;
    }
</style>
