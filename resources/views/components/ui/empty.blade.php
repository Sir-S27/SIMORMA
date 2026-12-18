@props(['judul', 'sub' => null, 'ikon' => 'folder'])

<div class="flex flex-col items-center rounded-kartu border border-dashed border-garis bg-white px-6 py-16 text-center">
    <span class="grid size-14 place-items-center rounded-full bg-mint text-hijau"><x-ui.icon :nama="$ikon" class="size-6" /></span>
    <h2 class="mt-4 text-base font-semibold">{{ $judul }}</h2>
    @if ($sub)<p class="mt-1 max-w-sm text-sm text-redup">{{ $sub }}</p>@endif
</div>
