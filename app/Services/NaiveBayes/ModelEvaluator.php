<?php

namespace App\Services\NaiveBayes;

use InvalidArgumentException;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Pembagian data (stratified split) dan metrik confusion matrix.
 * Kelas positif = anemia (label 1).
 */
final class ModelEvaluator
{
    /**
     * Bagi indeks data menjadi latih dan uji dengan proporsi kelas terjaga.
     * Hasil deterministik untuk seed yang sama dan tidak mengubah state RNG global.
     *
     * @param  list<int>  $labels
     * @return array{train: list<int>, test: list<int>}
     */
    public function stratifiedSplit(array $labels, float $trainRatio, int $seed): array
    {
        if ($trainRatio <= 0.0 || $trainRatio >= 1.0) {
            throw new InvalidArgumentException('Rasio data latih harus di antara 0 dan 1.');
        }

        $randomizer = new Randomizer(new Mt19937($seed));

        $byClass = [];
        foreach ($labels as $index => $label) {
            $byClass[(int) $label][] = $index;
        }
        ksort($byClass);

        $train = [];
        $test = [];

        foreach ($byClass as $indexes) {
            $shuffled = $randomizer->shuffleArray($indexes);
            $trainSize = (int) round(count($shuffled) * $trainRatio);

            $train = [...$train, ...array_slice($shuffled, 0, $trainSize)];
            $test = [...$test, ...array_slice($shuffled, $trainSize)];
        }

        sort($train);
        sort($test);

        return ['train' => $train, 'test' => $test];
    }

    /**
     * @param  list<int>  $actual
     * @param  list<int>  $predicted
     * @return array{tp: int, fp: int, fn: int, tn: int}
     */
    public function confusionMatrix(array $actual, array $predicted): array
    {
        if (count($actual) !== count($predicted)) {
            throw new InvalidArgumentException('Jumlah label aktual dan prediksi harus sama.');
        }

        $matrix = ['tp' => 0, 'fp' => 0, 'fn' => 0, 'tn' => 0];

        foreach ($actual as $index => $label) {
            $guess = $predicted[$index];

            if ($label === 1 && $guess === 1) {
                $matrix['tp']++;
            } elseif ($label === 0 && $guess === 1) {
                $matrix['fp']++;
            } elseif ($label === 1 && $guess === 0) {
                $matrix['fn']++;
            } else {
                $matrix['tn']++;
            }
        }

        return $matrix;
    }

    /**
     * @param  array{tp: int, fp: int, fn: int, tn: int}  $matrix
     * @return array{accuracy: float, precision: float, recall: float, f1: float}
     */
    public function metrics(array $matrix): array
    {
        ['tp' => $tp, 'fp' => $fp, 'fn' => $fn, 'tn' => $tn] = $matrix;

        $total = $tp + $fp + $fn + $tn;
        $precision = $this->divide($tp, $tp + $fp);
        $recall = $this->divide($tp, $tp + $fn);

        return [
            'accuracy' => $this->divide($tp + $tn, $total),
            'precision' => $precision,
            'recall' => $recall,
            'f1' => $this->divide(2 * $precision * $recall, $precision + $recall),
        ];
    }

    private function divide(float|int $numerator, float|int $denominator): float
    {
        return $denominator === 0 || $denominator === 0.0 ? 0.0 : $numerator / $denominator;
    }
}
