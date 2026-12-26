<?php

namespace App\Console\Commands;

use App\Services\AnemiaClassifier;
use Illuminate\Console\Command;
use RuntimeException;

class EvaluateAnemiaModel extends Command
{
    protected $signature = 'anemia:evaluate';

    protected $description = 'Uji model aktif dengan data uji';

    public function handle(AnemiaClassifier $classifier): int
    {
        try {
            $model = \App\Services\NaiveBayes\GaussianNaiveBayes::fromArray($classifier->activeModel()->parameters);
            $metrics = $classifier->evaluate($model);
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
