<?php

namespace App\Console\Commands;

use App\Services\AnemiaClassifier;
use Illuminate\Console\Command;
use RuntimeException;

class TrainAnemiaModel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'anemia:train {--alpha=1 : Parameter Laplace smoothing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Latih Naive Bayes dari tabel training_records dan aktifkan model hasilnya';

    /**
     * Execute the console command.
     */
    public function handle(AnemiaClassifier $classifier): int
    {
        try {
            $model = $classifier->train((float) $this->option('alpha'));
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Model #{$model->id} dilatih dari {$model->sample_count} data (alpha {$model->alpha}) dan diaktifkan.");

        $this->table(
            ['Latih:Uji', 'Akurasi (rata-rata)', 'SD', 'Presisi', 'Recall', 'F1'],
            collect($model->metrics['repeated_split'])->map(fn (array $row): array => [
                $row['train_ratio'].':'.(100 - $row['train_ratio']),
                $this->percent($row['accuracy']),
                $this->percent($row['accuracy_sd']),
                $this->percent($row['precision']),
                $this->percent($row['recall']),
                $this->percent($row['f1']),
            ])->all(),
        );

        return self::SUCCESS;
    }

    private function percent(float $value): string
    {
        return number_format($value * 100, 2).'%';
    }
}
