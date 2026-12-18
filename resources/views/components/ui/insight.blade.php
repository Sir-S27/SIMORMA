@props(['label', 'nilai', 'catatan', 'warna' => 'text-redup'])

<x-ui.card {{ $attributes }}>
    <div class="flex items-center justify-between">
        <span class="text-sm text-redup">{{ $label }}</span>
        <span class="grid size-8 place-items-center rounded-full border border-garis"><x-ui.icon nama="arrowUR" class="size-4" /></span>
    </div>
    <p class="mt-2 text-3xl font-bold">{{ $nilai }}</p>
    <p class="mt-1 text-xs font-medium {{ $warna }}">{{ $catatan }}</p>
</x-ui.card>
