<?php

namespace Database\Seeders;

use App\Models\TrainingRecord;
use App\Services\AnemiaClassifier;
use Illuminate\Database\Seeder;
use RuntimeException;

class TrainingRecordSeeder extends Seeder
{
    /**
     * Impor data penelitian yang sudah dibersihkan (database/data/dataset_anemia.csv).
     */
    public function run(): void
    {
        $path = database_path('data/dataset_anemia.csv');

        if (! is_readable($path)) {
            throw new RuntimeException("Berkas dataset tidak ditemukan: {$path}");
        }

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);

        TrainingRecord::query()->truncate();

        $records = [];

        while (($line = fgetcsv($handle)) !== false) {
            $row = array_combine($header, $line);

            $records[] = [
                'nomor_urut' => (int) $row['no'],
                ...collect(AnemiaClassifier::FEATURES)
                    ->mapWithKeys(fn (string $feature): array => [$feature => (int) $row[$feature]])
                    ->all(),
                'diagnosis_asli' => $row['diagnosis_asli'],
                'label' => (int) $row['label'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        fclose($handle);

        foreach (array_chunk($records, 100) as $chunk) {
            TrainingRecord::query()->insert($chunk);
        }
    }
}
