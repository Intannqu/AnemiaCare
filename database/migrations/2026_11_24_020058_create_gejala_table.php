<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gejala', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 60)->unique();
            $table->string('nama', 120);
            $table->text('deskripsi');
            $table->boolean('aktif')->default(true);
            $table->boolean('inti')->default(false);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        $now = now();

        $data = [
            ['usia', 'Usia', 'Usia saat ini.'],
            ['jenis_kelamin', 'Jenis Kelamin', 'Perbedaan seks yang didapat sejak lahir yang dibedakan antara laki-laki dan perempuan.'],
            ['kelemahan_kelelahan', 'Kelemahan & Kelelahan', 'Tubuh terasa lemah, lesu, dan mudah lelah saat beraktivitas.'],
            ['pusing', 'Pusing', 'Kepala terasa pusing atau berkunang-kunang.'],
            ['jantung_berdebar', 'Jantung Berdebar', 'Jantung terasa berdebar lebih cepat dari biasanya.'],
            ['sesak_napas', 'Sesak Napas', 'Napas terasa pendek atau sulit saat beraktivitas.'],
            ['hipotensi', 'Hipotensi', 'Kondisi ketika tekanan darah rendah (sistolik, diastolik, ataupun keduanya) lebih rendah dari nilai normal.'],
            ['perubahan_warna_tinja', 'Perubahan Warna Tinja', 'Kondisi dimana tinja berwarna hitam, lengket serta berbau menyengat, atau berwarna merah maroon hingga tampak bercampur darah.'],
        ];

        foreach ($data as $i => [$kode, $nama, $deskripsi]) {
            DB::table('gejala')->insert([
                'kode' => $kode,
                'nama' => $nama,
                'deskripsi' => $deskripsi,
                'aktif' => true,
                'inti' => true,
                'urutan' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gejala');
    }
};
