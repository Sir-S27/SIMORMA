<header class="mx-auto flex h-20 w-full max-w-[1400px] items-center justify-between px-8">
    <label class="relative block w-96">
        <span class="sr-only">Cari</span>
        <x-ui.icon nama="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-redup" />
        <input type="search" placeholder="Cari proker, berkas, atau lembaga"
            class="w-full rounded-xl border border-garis bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition-colors focus:border-hijau">
    </label>

    <div class="flex items-center gap-3">
        <button type="button" aria-label="Notifikasi" class="grid size-10 place-items-center rounded-full border border-garis bg-white transition-colors hover:bg-mint">
            <x-ui.icon nama="bell" class="size-5" />
        </button>
        <button type="button" aria-label="Pesan" class="grid size-10 place-items-center rounded-full border border-garis bg-white transition-colors hover:bg-mint">
            <x-ui.icon nama="chat" class="size-5" />
        </button>
    </div>
</header>
