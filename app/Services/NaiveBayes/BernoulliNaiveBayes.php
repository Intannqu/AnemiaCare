<?php

namespace App\Services\NaiveBayes;

use InvalidArgumentException;
use LogicException;

/**
 * Bernoulli Naive Bayes untuk atribut biner (0/1) dengan Laplace smoothing.
 *
 * Parameter dipelajari dari data latih:
 *   P(C=c)        = n_c / N
 *   P(x_i=1 | c)  = (n_ci + alpha) / (n_c + 2 * alpha)
 * Prediksi memakai log-probabilitas agar stabil secara numerik.
 */
final class BernoulliNaiveBayes
{
    /** @var array<int, float> */
    private array $priors = [];

    /** @var array<int, array<string, float>> kelas => fitur => P(x=1 | kelas) */
    private array $likelihoods = [];

    /** @var array<int, int> */
    private array $classCounts = [];

    private int $sampleCount = 0;

    /**
     * @param  list<string>  $features  Urutan nama atribut.
     */
    public function __construct(
        private readonly array $features,
        private readonly float $alpha = 1.0,
    ) {
        if ($alpha <= 0.0) {
            throw new InvalidArgumentException('Alpha harus lebih besar dari 0.');
        }
    }

    /**
     * Pulihkan model dari parameter hasil toArray().
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function fromArray(array $parameters): self
    {
        $model = new self($parameters['features'], (float) $parameters['alpha']);

        foreach ($parameters['priors'] as $class => $prior) {
            $model->priors[(int) $class] = (float) $prior;
        }

        foreach ($parameters['likelihoods'] as $class => $byFeature) {
            foreach ($byFeature as $feature => $probability) {
                $model->likelihoods[(int) $class][$feature] = (float) $probability;
            }
        }

        foreach ($parameters['class_counts'] as $class => $count) {
            $model->classCounts[(int) $class] = (int) $count;
        }

        $model->sampleCount = (int) $parameters['sample_count'];

        return $model;
    }

    /**
     * Latih model dari data.
     *
     * @param  list<array<string, int>>  $rows  Tiap baris: nama atribut => 0/1.
     * @param  list<int>  $labels  Label kelas tiap baris (0 = tidak anemia, 1 = anemia).
     */
    public function fit(array $rows, array $labels): self
    {
        if ($rows === [] || count($rows) !== count($labels)) {
            throw new InvalidArgumentException('Data latih kosong atau jumlah label tidak sama dengan jumlah baris.');
        }

        $classes = array_values(array_unique($labels));
        sort($classes);

        if (count($classes) < 2) {
            throw new InvalidArgumentException('Data latih harus memuat minimal dua kelas.');
        }

        $this->priors = [];
        $this->likelihoods = [];
        $this->classCounts = [];
        $this->sampleCount = count($rows);

        $featureCounts = [];

        foreach ($classes as $class) {
            $this->classCounts[$class] = 0;
            foreach ($this->features as $feature) {
                $featureCounts[$class][$feature] = 0;
            }
        }

        foreach ($rows as $index => $row) {
            $class = (int) $labels[$index];
            $this->classCounts[$class]++;

            foreach ($this->features as $feature) {
                $value = (int) ($row[$feature] ?? 0);

                if ($value !== 0 && $value !== 1) {
                    throw new InvalidArgumentException("Atribut {$feature} harus bernilai 0 atau 1.");
                }

                $featureCounts[$class][$feature] += $value;
            }
        }

        foreach ($classes as $class) {
            $this->priors[$class] = $this->classCounts[$class] / $this->sampleCount;

            foreach ($this->features as $feature) {
                $this->likelihoods[$class][$feature] =
                    ($featureCounts[$class][$feature] + $this->alpha)
                    / ($this->classCounts[$class] + 2 * $this->alpha);
            }
        }

        return $this;
    }

    /**
     * Probabilitas posterior tiap kelas.
     *
     * @param  array<string, int>  $row
     * @return array<int, float> kelas => probabilitas (jumlah = 1)
     */
    public function predictProbabilities(array $row): array
    {
        $logScores = $this->logScores($row);
        $max = max($logScores);

        $exp = [];
        foreach ($logScores as $class => $score) {
            $exp[$class] = exp($score - $max);
        }

        $sum = array_sum($exp);

        return array_map(fn (float $value): float => $value / $sum, $exp);
    }

    /**
     * Kelas dengan probabilitas posterior tertinggi.
     *
     * @param  array<string, int>  $row
     */
    public function predict(array $row): int
    {
        $probabilities = $this->predictProbabilities($row);
        arsort($probabilities);

        return (int) array_key_first($probabilities);
    }

    /**
     * Kontribusi tiap atribut terhadap log-odds kelas positif terhadap kelas negatif.
     * Nilai positif mendorong ke kelas $positive, negatif mendorong ke kelas $negative.
     *
     * @param  array<string, int>  $row
     * @return array<string, float>
     */
    public function featureContributions(array $row, int $positive = 1, int $negative = 0): array
    {
        $this->assertTrained();

        $contributions = [];

        foreach ($this->features as $feature) {
            $value = (int) ($row[$feature] ?? 0);
            $pPositive = $this->likelihoods[$positive][$feature];
            $pNegative = $this->likelihoods[$negative][$feature];

            $contributions[$feature] = $value === 1
                ? log($pPositive) - log($pNegative)
                : log(1 - $pPositive) - log(1 - $pNegative);
        }

        return $contributions;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $this->assertTrained();

        return [
            'features' => $this->features,
            'alpha' => $this->alpha,
            'sample_count' => $this->sampleCount,
            'class_counts' => $this->classCounts,
            'priors' => $this->priors,
            'likelihoods' => $this->likelihoods,
        ];
    }

    /**
     * @return list<string>
     */
    public function features(): array
    {
        return $this->features;
    }

    /**
     * @param  array<string, int>  $row
     * @return array<int, float>
     */
    private function logScores(array $row): array
    {
        $this->assertTrained();

        $scores = [];

        foreach ($this->priors as $class => $prior) {
            $score = log($prior);

            foreach ($this->features as $feature) {
                $probability = $this->likelihoods[$class][$feature];
                $score += (int) ($row[$feature] ?? 0) === 1
                    ? log($probability)
                    : log(1 - $probability);
            }

            $scores[$class] = $score;
        }

        return $scores;
    }

    private function assertTrained(): void
    {
        if ($this->priors === []) {
            throw new LogicException('Model belum dilatih.');
        }
    }
}
