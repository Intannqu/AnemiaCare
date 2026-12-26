<?php

namespace App\Services;

use App\Models\NaiveBayesModel;
use App\Models\Screening;
use App\Models\TrainingRecord;
use App\Services\NaiveBayes\GaussianNaiveBayes;
use App\Services\NaiveBayes\ModelEvaluator;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Menghubungkan Naive Bayes dengan database: melatih dari tabel training_records,
 * menyimpan parameter hasil belajar, dan mengklasifikasikan input skrining.
 */
class AnemiaClassifier
{
    /** Atribut numerik (dihitung dengan distribusi Gaussian). */
    public const NUMERIC_FEATURES = ['usia'];

    /** Atribut nominal bernilai 0/1. */
    public const NOMINAL_FEATURES = [
        'jenis_kelamin',
        'kelemahan_kelelahan',
        'jantung_berdebar',
        'sesak_napas',
        'pucat',
        'pusing',
        'hipotensi',
        'perubahan_warna_tinja',
    ];

    public const FEATURES = [...self::NUMERIC_FEATURES, ...self::NOMINAL_FEATURES];

    public function __construct(private readonly ModelEvaluator $evaluator) {}

    /**
     * Latih model dari data latih, uji dengan data uji, lalu aktifkan.
     */
    public function train(): NaiveBayesModel
    {
        [$rows, $labels] = $this->dataset('latih');

        if ($rows === []) {
            throw new RuntimeException('Data latih kosong. Jalankan: php artisan db:seed --class=TrainingRecordSeeder');
        }

        $model = (new GaussianNaiveBayes(self::NUMERIC_FEATURES, self::NOMINAL_FEATURES))->fit($rows, $labels);
        $metrics = $this->evaluate($model);

        return DB::transaction(function () use ($model, $rows, $metrics): NaiveBayesModel {
            NaiveBayesModel::query()->where('is_active', true)->update(['is_active' => false]);

            return NaiveBayesModel::query()->create([
                'alpha' => 1, // Laplace correction aktif
                'sample_count' => count($rows),
                'parameters' => $model->toArray(),
                'metrics' => $metrics,
                'is_active' => true,
                'trained_at' => now(),
            ]);
        });
    }

    /**
     * Uji model dengan data uji.
     *
     * @return array<string, mixed>
     */
    public function evaluate(GaussianNaiveBayes $model): array
    {
        [$rows, $labels] = $this->dataset('uji');
        $matrix = $this->evaluator->confusionMatrix($labels, array_map($model->predict(...), $rows));

        return [
            'test_count' => count($rows),
            'confusion_matrix' => $matrix,
            ...$this->evaluator->metrics($matrix),
        ];
    }

    public function activeModel(): NaiveBayesModel
    {
        $model = NaiveBayesModel::query()->where('is_active', true)->latest('trained_at')->first();

        if ($model === null) {
            throw new RuntimeException('Model Naive Bayes belum dilatih. Jalankan: php artisan anemia:train');
        }

        return $model;
    }

    /**
     * Ubah isian form skrining menjadi atribut model (usia tetap angka).
     *
     * @param  array<string, mixed>  $input  jenis_kelamin ('Laki-laki'|'Perempuan') dan gejala ('Ya'|'Tidak').
     * @return array<string, int>
     */
    public function featuresFromInput(array $input, CarbonInterface $birthDate, ?CarbonInterface $today = null): array
    {
        $today ??= now();

        $features = [
            'usia' => $this->ageInYears($birthDate, $today),
            'jenis_kelamin' => $input['jenis_kelamin'] === 'Laki-laki' ? 1 : 0,
        ];

        foreach (array_keys(Screening::LABEL_GEJALA) as $symptom) {
            $features[$symptom] = ($input[$symptom] ?? 'Tidak') === 'Ya' ? 1 : 0;
        }

        return $features;
    }

    public function ageInYears(CarbonInterface $birthDate, ?CarbonInterface $today = null): int
    {
        return (int) $birthDate->diffInYears($today ?? now(), true);
    }

    /**
     * @param  array<string, int>  $features
     * @return array{hasil: string, probabilitas_anemia: float}
     */
    public function classify(array $features, NaiveBayesModel $model): array
    {
        $classifier = GaussianNaiveBayes::fromArray($model->parameters);
        $probabilities = $classifier->predictProbabilities($features);
        $prediction = $classifier->predict($features);

        return [
            'hasil' => $prediction === 1 ? Screening::HASIL_ANEMIA : Screening::HASIL_TIDAK_ANEMIA,
            'probabilitas_anemia' => round($probabilities[1], 6),
        ];
    }

    /**
     * @param  'latih'|'uji'  $type
     * @return array{0: list<array<string, int>>, 1: list<int>}
     */
    private function dataset(string $type): array
    {
        $records = TrainingRecord::query()->where('jenis_data', $type)->orderBy('id')->get();

        return [
            $records->map(fn (TrainingRecord $record): array => collect(self::FEATURES)
                ->mapWithKeys(fn (string $feature): array => [$feature => (int) $record->{$feature}])
                ->all())->all(),
            $records->map(fn (TrainingRecord $record): int => (int) $record->label)->all(),
        ];
    }
}
