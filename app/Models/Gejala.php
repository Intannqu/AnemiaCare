<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gejala extends Model
{
    protected $table = 'gejala';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'aktif',
        'inti',
        'urutan'
    ];

    /**
     * Get the attributes that should be cast
     *
     * @return array<string, string>
     */
    protected function casts(): array{
        return [
            'aktif' => 'boolean',
            'inti' => 'boolean',
            'urutan' => 'integer',
        ];
    }
}
