<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Samakan urutan gejala dengan kolom data RapidMiner. */
    public function up(): void
    {
        $order = ['jenis_kelamin', 'usia', 'kelemahan_kelelahan', 'jantung_berdebar', 'sesak_napas', 'pucat', 'pusing', 'hipotensi', 'perubahan_warna_tinja'];

        foreach ($order as $index => $code) {
            DB::table('gejala')->where('kode', $code)->update(['urutan' => $index + 1]);
        }
    }

    public function down(): void {}
};
