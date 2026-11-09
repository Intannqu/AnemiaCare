<?php

namespace App\Console\Commands;

use App\Services\AnemiaClassifier;
use Illuminate\Console\Command;

class EvaluateAnemiaModel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'anemia:evaluate {--alpha=1 : Parameter Laplace smoothing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tampilkan confusion matrix, akurasi, presisi, dan recall pada pembagian 90:10 sampai 50:50';

    /**
     * Execute the console command.
     */
    public function handle(AnemiaClassifier $classifier): int
    {
        $metrics = $classifier->evaluateFromDatabase((float) $this->option('alpha'));

        $this->info('Satu kali pembagian stratified (seed '.$metrics['seed'].') — angka untuk tabel di bab hasil:');
        $this->table(
            ['Latih:Uji', 'Data latih', 'Data uji', 'TP', 'FP', 'FN', 'TN', 'Akurasi', 'Presisi', 'Recall'],
            collect($metrics['single_split'])->map(fn (array $row): array => [
                $row['train_ratio'].':'.(100 - $row['train_ratio']),
                $row['train_count'],
                $row['test_count'],
                $row['confusion_matrix']['tp'],
                $row['confusion_matrix']['fp'],
                $row['confusion_matrix']['fn'],
                $row['confusion_matrix']['tn'],
                number_format($row['accuracy'] * 100, 2).'%',
                number_format($row['precision'] * 100, 2).'%',
                number_format($row['recall'] * 100, 2).'%',
            ])->all(),
        );

        $this->info('Rata-rata dari '.AnemiaClassifier::EVALUATION_REPEATS.' pembagian acak (lebih stabil):');
        $this->table(
            ['Latih:Uji', 'Akurasi', 'SD akurasi', 'Presisi', 'Recall', 'F1'],
            collect($metrics['repeated_split'])->map(fn (array $row): array => [
                $row['train_ratio'].':'.(100 - $row['train_ratio']),
                number_format($row['accuracy'] * 100, 2).'%',
                number_format($row['accuracy_sd'] * 100, 2).'%',
                number_format($row['precision'] * 100, 2).'%',
                number_format($row['recall'] * 100, 2).'%',
                number_format($row['f1'] * 100, 2).'%',
            ])->all(),
        );

        return self::SUCCESS;
    }
}
