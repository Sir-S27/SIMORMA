@php
    // [kode, warna, sudut dalam derajat] — lima titik di lingkaran putus-putus.
    $simpul = [
        ['HI', 'bg-biru', -90],
        ['US', 'bg-oranye', -18],
        ['HM', 'bg-ungu', 54],
        ['BM', 'bg-kuning', 126],
        ['AD', 'bg-sukses', 198],
    ];
@endphp

<div class="relative size-68 rounded-full bg-mint">
    <span class="absolute inset-8 rounded-full border border-dashed border-redup/40"></span>

    <span class="absolute left-23 top-23 grid size-22 place-items-center rounded-full bg-hijau text-white">
        <x-ui.icon nama="users" class="size-9" />
    </span>

    @foreach ($simpul as [$kode, $warna, $sudut])
        <span class="absolute grid size-10 place-items-center rounded-full text-xs font-bold text-white {{ $warna }}"
            style="left: {{ round(136 + 104 * cos(deg2rad($sudut)) - 20) }}px; top: {{ round(136 + 104 * sin(deg2rad($sudut)) - 20) }}px">{{ $kode }}</span>
    @endforeach
</div>