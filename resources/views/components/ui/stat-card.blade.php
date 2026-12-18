@props(['label', 'ikon', 'nilai', 'delta' => null, 'naik' => true])

<x-ui.card {{ $attributes }}>
    <div class="flex items-center justify-between">
        <span class="text-sm text-redup">{{ $label }}</span>
        <span class="grid size-9 place-items-center rounded-full bg-mint text-hijau"><x-ui.icon :nama="$ikon" class="size-4" /></span>
    </div>
    <div class="mt-3 flex items-end gap-2">
        <span class="text-4xl font-bold leading-none">{{ $nilai }}</span>
        @if ($delta)
            <x-ui.badge :status="$naik ? 'diterima' : 'ditolak'">{{ $delta }}</x-ui.badge>
        @endif
    </div>
</x-ui.card>
