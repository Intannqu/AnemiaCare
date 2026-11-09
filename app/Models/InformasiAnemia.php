<?php

namespace App\Models;

use Database\Factories\InformasiAnemiaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

#[Fillable(['kategori', 'judul', 'deskripsi', 'ikon', 'urutan', 'aktif'])]
class InformasiAnemia extends Model
{
    use HasFactory;

    protected $table = 'informasi_anemia';

    /**
     * Kategori informasi (kunci => nama tampilan). Urutan disini juga urutan tampil
     *
     * @var array<string, string>
     */
    public const KATEGORI = [
        'pengertian' => 'Pengertian',
        'gejala' => 'Gejala',
        'penyebab' => 'Penyebab',
        'pencegahan' => 'Pencegahan',
        'lainnya' => 'Informasi Lainnya',
    ];

    /**
     * Get the attributes that should be cast
     *
     * @return array<string, string>
     */
    protected function casts(): array {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    /**
     * Semua informasi, diurutkan menurut kategori, urutan, lalu waktu dibuat
     *
     * @return Collection<int, self>
     */
    public static function terurut(bool $hanyaAktif = false): Collection {
        $kunci = array_keys(self::KATEGORI);

        return self::query()
            ->when($hanyaAktif, fn ($query) => $query->where('aktif', true))
            ->get()
            ->sort(fn (self $a, self $b): int => [
                (int) array_search($a->kategori, $kunci, true), $a->urutan, $a->id,
            ] <=> [
                (int) array_search($b->kategori, $kunci, true), $b->urutan, $b->id,
            ])
            ->values();
    }

    public function labelKategori(): string {
        return self::KATEGORI[$this->kategori] ?? $this->kategori;
    }
}
