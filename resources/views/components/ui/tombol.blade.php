@props(['jenis' => 'utama', 'ikon' => null, 'href' => null])

@php
    $warna = [
        'putih' => 'bg-white text-hijau hover:bg-mint',
        'utama' => 'bg-hijau text-white hover:bg-hijau-tua',
        'garis' => 'border border-garis bg-white text-hijau hover:bg-mint',
        'bahaya' => 'border border-merah/40 bg-white text-merah hover:bg-red-50',
    ][$jenis];
    $kelas = 'inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold transition-colors';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$kelas, $warna]) }}>
        @if ($ikon)<x-ui.icon :nama="$ikon" class="size-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $attributes->get('type', 'button') }}" {{ $attributes->except('type')->class([$kelas, $warna]) }}>
        @if ($ikon)<x-ui.icon :nama="$ikon" class="size-4" />@endif
        {{ $slot }}
    </button>
@endif
