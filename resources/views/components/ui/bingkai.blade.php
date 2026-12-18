@props(['hijau' => false])

<div {{ $attributes->class([
    'flex min-h-dvh w-full flex-col',
    'bg-latar' => ! $hijau,
    'bg-hijau' => $hijau,
]) }}>
    {{ $slot }}
</div>