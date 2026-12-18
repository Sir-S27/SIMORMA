@php
    $pesan = session('sukses') ?? session('galat');
    $sukses = session()->has('sukses');
@endphp

@if ($pesan)
    <div role="alert" @class([
        'mb-4 rounded-xl border px-4 py-3 text-sm font-medium',
        'border-green-200 bg-green-50 text-green-700' => $sukses,
        'border-red-200 bg-red-50 text-red-600' => ! $sukses,
    ])>{{ $pesan }}</div>
@endif
