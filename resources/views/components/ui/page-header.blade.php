@props(['judul', 'sub' => null])

<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold">{{ $judul }}</h1>
        @if ($sub)<p class="mt-1 text-sm text-redup">{{ $sub }}</p>@endif
    </div>
    <div class="flex items-center gap-3">{{ $slot }}</div>
</div>
