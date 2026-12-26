<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nomor_urut',
    'usia',
    'jenis_kelamin',
    'kelemahan_kelelahan',
    'jantung_berdebar',
    'sesak_napas',
    'pucat',
    'pusing',
    'perubahan_warna_tinja',
    'hipotensi',
    'diagnosis_asli',
    'label',
    'jenis_data',
])]
class TrainingRecord extends Model
{
    //
}
