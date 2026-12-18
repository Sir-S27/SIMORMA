<?php

namespace App\Mock;

/** Data contoh Dashboard Ormawa. Bentuknya dibuat sama dengan data asli nanti. */
class DashboardOrmawa
{
    public static function data(): array
    {
        return [
            'sapaan' => 'Selamat Pagi, HIMA Informatika',
            'tanggal' => 'Kamis, 22 Mei 2025 · Periode 2025/2026',
            'statistik' => [
                ['label' => 'Proker aktif', 'ikon' => 'target', 'nilai' => '6', 'delta' => '↑ 12%', 'naik' => true],
                ['label' => 'Progres rata-rata', 'ikon' => 'chart', 'nilai' => '72%', 'delta' => '↑ 8%', 'naik' => true],
            ],
            'insight' => [
                ['label' => 'Berkas ditolak', 'nilai' => '1', 'catatan' => 'Perlu diunggah ulang', 'warna' => 'text-merah'],
                ['label' => 'Menunggu BEM', 'nilai' => '2', 'catatan' => 'Sedang diperiksa', 'warna' => 'text-amber-700'],
            ],
            'sorotan' => [
                'judul' => 'LPJ 2026',
                'status' => 'Belum diunggah',
                'baris' => [['calendar', 'Batas 24 Mei 2025'], ['folder', 'Folder dari BEM'], ['bell', 'Pengingat BEM aktif']],
                'besar' => '3',
                'kecil' => 'hari lagi',
                'persen' => 67,
            ],
            'bulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'proker_per_bulan' => [1, 2, 1, 3, 2, 2, 1, 3, 2, 2, 1, 2],
            'progres' => [40, 48, 45, 58, 66, 60, 52, 70, 62, 72, 68, 78],
            'status_proker' => ['Selesai' => 2, 'Berjalan' => 3, 'Menunggu' => 1],
            'berkas_terbaru' => [
                ['nama' => 'LPJ Seminar Teknologi.pdf', 'folder' => 'LPJ 2026', 'tanggal' => '21 Mei 2025', 'status' => 'menunggu'],
                ['nama' => 'Proposal Seminar.pdf', 'folder' => 'Proposal 2026', 'tanggal' => '20 Mei 2025', 'status' => 'diterima'],
                ['nama' => 'Laporan Workshop.pdf', 'folder' => 'Laporan Bulanan', 'tanggal' => '19 Mei 2025', 'status' => 'ditolak'],
            ],
        ];
    }
}
