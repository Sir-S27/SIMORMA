@props(['label', 'name', 'type' => 'text', 'value' => null, 'ikon' => null, 'placeholder' => ''])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-redup">{{ $label }}</label>
    <div @class([
        'flex items-center gap-3 rounded-xl border bg-white px-4 py-3 transition-colors focus-within:border-hijau',
        'border-garis' => ! $errors->has($name),
        'border-merah' => $errors->has($name),
    ])>
        @if ($ikon)<x-ui.icon :nama="$ikon" class="size-4 shrink-0 text-redup" />@endif
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" placeholder="{{ $placeholder }}"
            value="{{ $type === 'password' ? '' : old($name, $value) }}"
            {{ $attributes->class('w-full bg-transparent text-sm outline-none placeholder:text-redup/60') }}>
    </div>
    @error($name)
        <p class="mt-1.5 text-sm text-merah">{{ $message }}</p>
    @enderror
</div>
