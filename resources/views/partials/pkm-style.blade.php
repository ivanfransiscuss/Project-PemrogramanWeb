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
</style>
