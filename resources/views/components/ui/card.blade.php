@props(['hijau' => false])

<div {{ $attributes->class([
    'rounded-kartu p-5',
    'bg-white shadow-kartu' => ! $hijau,
    'bg-hijau text-white' => $hijau,
]) }}>
    {{ $slot }}
</div>
