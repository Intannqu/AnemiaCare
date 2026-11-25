<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'naive_bayes_model_id',
    'nama',
    'jenis_kelamin',
    'tanggal_lahir',
    'usia',
    'fitur',
    'hasil',
    'probabilitas_anemia',
])]
class Screening extends Model
{
    use HasUlids;

    public const HASIL_ANEMIA = 'anemia';

    public const HASIL_TIDAK_ANEMIA = 'tidak_anemia';

    /**
     * Nama tampilan tiap gejala (kunci = nama atribut model).
     *
     * @var array<string, string>
     */
    public const LABEL_GEJALA = [
        'kelemahan_kelelahan' => 'Kelemahan & kelelahan',
        'jantung_berdebar' => 'Jantung berdebar',
        'sesak_napas' => 'Sesak napas',
        'pucat' => 'Pucat',
        'pusing' => 'Pusing',
        'perubahan_warna_tinja' => 'Perubahan warna tinja',
        'hipotensi' => 'Tekanan darah rendah',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'fitur' => 'array',
            'probabilitas_anemia' => 'float',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<NaiveBayesModel, $this>
     */
    public function naiveBayesModel(): BelongsTo
    {
        return $this->belongsTo(NaiveBayesModel::class);
    }

    public function isAnemia(): bool
    {
        return $this->hasil === self::HASIL_ANEMIA;
    }

        /**
     * Daftar gejala yang dialami pasien.
     *
     * @return list<string>
     */
    public function gejalaDialami(): array
    {
        $inti = collect(self::LABEL_GEJALA)
            ->filter(fn (string $label, string $kode): bool => (int) ($this->fitur[$kode] ?? 0) === 1)
            ->values()
            ->all();

        $tambahan = array_values((array) ($this->fitur['tambahan'] ?? []));

        return array_merge($inti, $tambahan);
    }
}
