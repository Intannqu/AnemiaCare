<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('training_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('nomor_urut')->nullable();
            $table->unsignedTinyInteger('usia');
            $table->unsignedTinyInteger('jenis_kelamin');
            $table->unsignedTinyInteger('kelemahan_kelelahan');
            $table->unsignedTinyInteger('jantung_berdebar');
            $table->unsignedTinyInteger('sesak_napas');
            $table->unsignedTinyInteger('pucat');
            $table->unsignedTinyInteger('pusing');
            $table->unsignedTinyInteger('perubahan_warna_tinja');
            $table->unsignedTinyInteger('hipotensi');
            $table->string('diagnosis_asli');
            $table->unsignedTinyInteger('label')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_records');
    }
};
