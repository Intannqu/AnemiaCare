<?php

namespace App\Services\NaiveBayes;

use InvalidArgumentException;
use LogicException;

/**
 * Gaussian Naive Bayes dengan perhitungan mengikuti operator "Naive Bayes" RapidMiner:
 * - atribut numerik (usia)   : distribusi Gaussian (mean dan simpangan baku sampel, n-1)
 * - atribut nominal (0/1)    : frekuensi per kelas dengan Laplace correction f = 1/N
 * - prior                    : n_kelas / N
 */
final class GaussianNaiveBayes
{
    private const MIN_STD = 0.001;

    /** @var array<string, mixed> */
    private array $parameters = [];

    /**
     * @param  list<string>  $numericFeatures
     * @param  list<string>  $nominalFeatures  Bernilai 0 atau 1.
     */
    public function __construct(
        private readonly array $numericFeatures,
        private readonly array $nominalFeatures,
    ) {}

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function fromArray(array $parameters): self
    {
        if (! isset($parameters['gaussian'])) {
            throw new InvalidArgumentException('Model lama (bukan Gaussian). Jalankan ulang: php artisan anemia:train');
        }

        $model = new self($parameters['numeric_features'], $parameters['nominal_features']);
        $model->parameters = $parameters;

        return $model;
    }

    /**
     * @param  list<array<string, int>>  $rows
     * @param  list<int>  $labels  0 = non anemia, 1 = anemia
     */
    public function fit(array $rows, array $labels): self
    {
        $total = count($rows);

        if ($total === 0 || $total !== count($labels) || count(array_unique($labels)) < 2) {
            throw new InvalidArgumentException('Data latih harus terisi dan memuat dua kelas.');
        }

        $correction = 1 / $total;
        $priors = $gaussian = $likelihoods = $classCounts = [];

        foreach ([0, 1] as $class) {
            $members = array_values(array_filter($rows, fn (int $i): bool => $labels[$i] === $class, ARRAY_FILTER_USE_KEY));
            $count = count($members);

            if ($count < 2) {
                throw new InvalidArgumentException('Setiap kelas minimal memiliki 2 data.');
            }

            $classCounts[$class] = $count;
            $priors[$class] = $count / $total;

            foreach ($this->numericFeatures as $feature) {
                $values = array_column($members, $feature);
                $mean = array_sum($values) / $count;
                $squares = array_sum(array_map(fn (int|float $v): float => ($v - $mean) ** 2, $values));

                $gaussian[$class][$feature] = [
                    'mean' => $mean,
                    'std' => max(sqrt($squares / ($count - 1)), self::MIN_STD),
                ];
            }

            foreach ($this->nominalFeatures as $feature) {
                $ones = array_sum(array_column($members, $feature));
                $likelihoods[$class][$feature] = ($ones + $correction) / ($count + 2 * $correction);
            }
        }

        $this->parameters = [
            'numeric_features' => $this->numericFeatures,
            'nominal_features' => $this->nominalFeatures,
            'sample_count' => $total,
            'class_counts' => $classCounts,
            'priors' => $priors,
            'gaussian' => $gaussian,
            'likelihoods' => $likelihoods,
        ];

        return $this;
    }

    /**
     * @param  array<string, int>  $row
     * @return array<int, float> kelas => probabilitas posterior
     */
    public function predictProbabilities(array $row): array
    {
        $parameters = $this->toArray();
        $scores = [];

        foreach ([0, 1] as $class) {
            $score = log($parameters['priors'][$class]);

            foreach ($this->numericFeatures as $feature) {
                ['mean' => $mean, 'std' => $std] = $parameters['gaussian'][$class][$feature];
                $score += -log($std * sqrt(2 * M_PI)) - 0.5 * (($row[$feature] - $mean) / $std) ** 2;
            }

            foreach ($this->nominalFeatures as $feature) {
                $p = $parameters['likelihoods'][$class][$feature];
                $score += log((int) $row[$feature] === 1 ? $p : 1 - $p);
            }

            $scores[$class] = $score;
        }

        $max = max($scores);
        $exp = array_map(fn (float $score): float => exp($score - $max), $scores);
        $sum = array_sum($exp);

        return array_map(fn (float $value): float => $value / $sum, $exp);
    }

    /**
     * @param  array<string, int>  $row
     */
    public function predict(array $row): int
    {
        $probabilities = $this->predictProbabilities($row);

        return $probabilities[1] > $probabilities[0] ? 1 : 0;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        if ($this->parameters === []) {
            throw new LogicException('Model belum dilatih.');
        }

        return $this->parameters;
    }
}
