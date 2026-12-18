@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    {{-- Susunan desktop: grid 12 kolom. Responsif menyusul: tiap blok jadi satu kolom di layar kecil. --}}
    <div class="grid grid-cols-12 gap-4">

        <x-ui.card class="col-span-12 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $sapaan }}</h1>
                <p class="mt-1 text-sm text-redup">{{ $tanggal }}</p>
            </div>
            <x-ui.tombol ikon="upload" :href="url('ormawa/berkas')">Upload Berkas</x-ui.tombol>
        </x-ui.card>

        <div class="col-span-6 grid grid-cols-2 gap-4">
            @foreach ($statistik as $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" :delta="$s['delta']" :naik="$s['naik']" />
            @endforeach
            @foreach ($insight as $i)
                <x-ui.insight :label="$i['label']" :nilai="$i['nilai']" :catatan="$i['catatan']" :warna="$i['warna']" />
            @endforeach
        </div>

        <x-ui.hero-card class="col-span-6" :judul="$sorotan['judul']" :status="$sorotan['status']" :baris="$sorotan['baris']"
            :besar="$sorotan['besar']" :kecil="$sorotan['kecil']" :persen="$sorotan['persen']" />

        <x-ui.card class="col-span-8">
            <div class="mb-4">
                <h2 class="text-base font-semibold">Proker per Bulan</h2>
                <p class="text-sm text-redup">Jumlah proker dan progres rata-rata 2025</p>
            </div>
            <div class="h-64"><canvas id="grafikProker" aria-label="Grafik proker per bulan" role="img"></canvas></div>
        </x-ui.card>

        <x-ui.card class="col-span-4">
            <h2 class="text-base font-semibold">Status Proker</h2>
            <p class="mb-4 text-sm text-redup">{{ array_sum($status_proker) }} proker periode ini</p>
            <div class="h-56"><canvas id="grafikStatus" aria-label="Status proker" role="img"></canvas></div>
        </x-ui.card>

        <x-ui.card class="col-span-12">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ url('ormawa/berkas') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat semua</a>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-latar text-redup">
                    <tr>
                        <th class="rounded-l-xl px-4 py-2.5 font-medium">Berkas</th>
                        <th class="px-4 py-2.5 font-medium">Folder</th>
                        <th class="px-4 py-2.5 font-medium">Tanggal unggah</th>
                        <th class="rounded-r-xl px-4 py-2.5 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/60">
                    @forelse ($berkas_terbaru as $b)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="flex items-center gap-3 font-semibold">
                                    <span class="grid size-9 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="file" class="size-4" /></span>{{ $b['nama'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-redup">{{ $b['folder'] }}</td>
                            <td class="px-4 py-3 text-redup">{{ $b['tanggal'] }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$b['status']" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-redup">Belum ada berkas diunggah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-ui.card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafikProker'), {
            data: {
                labels: @json($bulan),
                datasets: [
                    { type: 'bar', label: 'Jumlah proker', data: @json($proker_per_bulan), backgroundColor: '#cfe3db', borderRadius: 6, yAxisID: 'y' },
                    { type: 'line', label: 'Progres (%)', data: @json($progres), borderColor: '#22c55e', tension: 0.4, pointRadius: 0, yAxisID: 'y1' },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#e8eeec' } },
                    y1: { position: 'right', min: 0, max: 100, grid: { drawOnChartArea: false } },
                },
                plugins: { legend: { position: 'bottom' } },
            },
        });

        new Chart(document.getElementById('grafikStatus'), {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($status_proker)),
                datasets: [{ data: @json(array_values($status_proker)), backgroundColor: ['#1f5a4f', '#f5b301', '#d5dedb'], borderWidth: 0 }],
            },
            options: { cutout: '68%', maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } },
        });
    </script>
@endpush
