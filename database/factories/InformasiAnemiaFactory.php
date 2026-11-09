<?php

namespace Database\Factories;

use App\Models\InformasiAnemia;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/**
 * @extends Factory<InformasiAnemia>
 */
class InformasiAnemiaFactory extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    #[Override]
    public function definition(): array
    {
        return [
            'kategori' => 'penyebab',
            'judul' => fake()->sentence(3),
            'deskripsi' => fake()->paragraph(),
            'ikon' => null,
            'urutan' => 1,
            'aktif' => true,
        ];
    }

    /**
     * Informasi yang disembunyikan dari halaman pengunjung
     */
    public function tersembunyi(): static {
        return $this->state(fn (array $attributes) => ['aktif' => false]);
    }
}
