<?php

namespace Database\Seeders;

use App\Models\InformasiAnemia;
use Illuminate\Database\Seeder;

class InformasiAnemiaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['pengertian', 'Apa itu Anemia?', 'Anemia adalah suatu kejadian dimana tubuh memiliki jumlah sel darah merah (eritrosit) yang terlalu sedikit, dimana sel darah merah mengandung hemoglobin (Hb) yang berfungsi sebagai pembawa oksigen ke seluruh jaringan tubuh.', null],

            ['gejala', 'Gejala Anemia', 'Secara umum gejala anemia tidak spesifik, antara lain kelelahan, pusing atau merasa kepala ringan, tangan dan kaki dingin, sakit kepala, dan sesak napas terutama saat beraktivitas. Pada anemia berat dapat muncul gejala yang lebih serius seperti kulit dan selaput lendir pucat, detak jantung yang cepat, serta pusing saat berdiri.', null],

            ['penyebab', 'Pendarahan', 'Hilangnya darah dari pembuluh darah (Pendarahan). Anemia dapat disebabkan oleh hematemesis, melena atau perdarahan yang terjadi dalam rongga abdomen, toraks, usus, dan jaringan lunak.', null],
            ['penyebab', 'Kerusakan Sel Darah Merah', 'Anemia akibat peningkatan destruksi atau kerusakan sel darah merah (eritrosit) terjadi ketika penghancuran eritrosit melebihi kemampuan sumsum tulang untuk memproduksi eritrosit baru. Kondisi tersebut dapat disebabkan oleh peningkatan aktivitas Sistem Retikuloendotelial (Reticuloendothelial System/RES), terutama di limpa dan hati, yang berperan dalam menghancurkan eritrosit yang abnormal atau rusak. Contoh anemia yang termasuk dalam kelompok ini adalah anemia hemolitik dan anemia sel sabit (sickle cell anemia).', null],
            ['penyebab', 'Menurunnya Produksi Sel Darah Merah', 'Anemia karena menurunnya produksi sel darah merah, anemia tersebut dapat disebabkan karena kekurangan unsur penyusun sel darah merah (asam folat, vitamin B12 dan zat besi), gangguan fungsi sum-sum tulang seperti adanya tumor, pengobatan, toksin serta berkurangnya eritropoitin (pada penyakit ginjal kronik). Contohnya yaitu anemia defisiensi besi, anemia megaloblastik, anemia aplastik.', null],

            ['pencegahan', 'Konsumsi Makanan Bergizi', 'Perbanyak makanan yang mengandung zat besi, asam folat, dan vitamin B12.', '🥗'],
            ['pencegahan', 'Konsumsi Tablet Tambah Darah', 'Konsumsi tablet tambah darah sesuai anjuran tenaga kesehatan.', '💊'],
            ['pencegahan', 'Rutin Olahraga', 'Rutin berolahraga untuk menjaga kebugaran dan kesehatan tubuh.', '🏸'],
        ];

        $urutan = [];

        foreach ($data as [$kategori, $judul, $deskripsi, $ikon]) {
            $urutan[$kategori] = ($urutan[$kategori] ?? 0) + 1;

            InformasiAnemia::query()->firstOrCreate(
                ['kategori' => $kategori, 'judul' => $judul],
                ['deskripsi' => $deskripsi, 'ikon' => $ikon, 'urutan' => $urutan[$kategori], 'aktif' => true],
            );
        }
    }
}
