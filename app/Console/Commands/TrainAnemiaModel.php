<?php

namespace App\Console\Commands;

use App\Services\AnemiaClassifier;
use Illuminate\Console\Command;
use RuntimeException;

class TrainAnemiaModel extends Command
{
    protected $signature = 'anemia:train';

    protected $description = 'Latih Gaussian Naive Bayes dari data latih lalu aktifkan';

    public function handle(AnemiaClassifier $classifier): int
    {
        try {
            $metrics = $classifier->train()->metrics;
        } catch (RuntimeException|\InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $matrix = $metrics['confusion_matrix'];

        $this->info("Data uji: {$metrics['test_count']}");
        $this->table(['', 'Aktual Anemia', 'Aktual Non Anemia'], [
            ['Prediksi Anemia', $matrix['tp'], $matrix['fp']],
            ['Prediksi Non Anemia', $matrix['fn'], $matrix['tn']],
        ]);
        $this->table(['Akurasi', 'Presisi', 'Recall', 'F1'], [array_map(
            fn (string $key): string => number_format($metrics[$key] * 100, 2).'%',
            ['accuracy', 'precision', 'recall', 'f1'],
        )]);

        return self::SUCCESS;
    }
}
