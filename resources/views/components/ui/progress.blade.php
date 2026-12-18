@props(['nilai' => 0, 'warna' => 'bg-hijau'])

<div class="h-1.5 overflow-hidden rounded-full bg-mint" role="progressbar" aria-valuenow="{{ $nilai }}" aria-valuemin="0" aria-valuemax="100">
    <div class="h-full rounded-full {{ $warna }}" style="width: {{ $nilai }}%"></div>
</div>
