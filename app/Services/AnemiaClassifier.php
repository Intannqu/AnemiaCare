<?php

namespace App\Services;

use App\Models\NaiveBayesModel;
use App\Models\Screening;
use App\Models\TrainingRecord;
use App\Services\NaiveBayes\BernoulliNaiveBayes;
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
    /**
     * Urutan atribut model (sama dengan kolom training_records).
     *
     * @var list<string>
     */
    public const FEATURES = [
        'usia',
        'jenis_kelamin',
        'kelemahan_kelelahan',
        'jantung_berdebar',
        'sesak_napas',
        'pucat',
        'pusing',
        'perubahan_warna_tinja',
        'hipotensi',
    ];

    /** Batas usia: 0 = di bawah 15 tahun, 1 = 15 tahun ke atas. */
    public const ADULT_AGE = 15;

    /**
     * Rasio data latih (%) yang dievaluasi; sama dengan tabel perbandingan di RapidMiner (95:5 sampai 50:50).
     *
     * @var list<int>
     */
    public const SPLIT_PERCENTAGES = [95, 90, 85, 80, 75, 70, 65, 60, 55, 50];

    public const EVALUATION_SEED = 42;

    public const EVALUATION_REPEATS = 30;

    public function __construct(private readonly ModelEvaluator $evaluator) {}

    /**
     * Latih model dari seluruh data di training_records, evaluasi, lalu aktifkan.
     */
    public function train(float $alpha = 1.0): NaiveBayesModel
    {
        [$rows, $labels] = $this->trainingData();

        if ($rows === []) {
            throw new RuntimeException('Tabel training_records kosong. Jalankan: php artisan db:seed --class=TrainingRecordSeeder');
        }

        $model = (new BernoulliNaiveBayes(self::FEATURES, $alpha))->fit($rows, $labels);

        return DB::transaction(function () use ($model, $rows, $labels, $alpha): NaiveBayesModel {
            NaiveBayesModel::query()->where('is_active', true)->update(['is_active' => false]);

            return NaiveBayesModel::query()->create([
                'alpha' => $alpha,
                'sample_count' => count($rows),
                'parameters' => $model->toArray(),
                'metrics' => $this->evaluate($rows, $labels, $alpha),
                'is_active' => true,
                'trained_at' => now(),
            ]);
        });
    }

    /**
     * Evaluasi pada beberapa rasio data latih:data uji (stratified).
     *
     * @param  list<array<string, int>>  $rows
     * @param  list<int>  $labels
     * @return array<string, mixed>
     */
    public function evaluate(array $rows, array $labels, float $alpha): array
    {
        $splits = [];
        $repeated = [];

        foreach (self::SPLIT_PERCENTAGES as $percentage) {
            $ratio = $percentage / 100;

            $splits[] = $this->evaluator->evaluateSplit($rows, $labels, self::FEATURES, $alpha, $ratio, self::EVALUATION_SEED);
            $repeated[] = $this->evaluator->evaluateRepeated(
                $rows, $labels, self::FEATURES, $alpha, $ratio, self::EVALUATION_REPEATS, self::EVALUATION_SEED,
            );
        }

        return [
            'seed' => self::EVALUATION_SEED,
            'single_split' => $splits,
            'repeated_split' => $repeated,
        ];
    }

    /**
     * Evaluasi ulang dari data yang ada di database tanpa menyimpan model.
     *
     * @return array<string, mixed>
     */
    public function evaluateFromDatabase(float $alpha = 1.0): array
    {
        [$rows, $labels] = $this->trainingData();

        return $this->evaluate($rows, $labels, $alpha);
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
     * Ubah isian form skrining menjadi atribut biner model.
     *
     * @param  array<string, mixed>  $input  jenis_kelamin ('Laki-laki'|'Perempuan') dan gejala ('Ya'|'Tidak').
     * @return array<string, int>
     */
    public function featuresFromInput(array $input, CarbonInterface $birthDate, ?CarbonInterface $today = null): array
    {
        $today ??= now();

        $features = [
            'usia' => $this->ageInYears($birthDate, $today) >= self::ADULT_AGE ? 1 : 0,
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
        $classifier = BernoulliNaiveBayes::fromArray($model->parameters);
        $probabilities = $classifier->predictProbabilities($features);
        $prediction = $classifier->predict($features);

        return [
            'hasil' => $prediction === 1 ? Screening::HASIL_ANEMIA : Screening::HASIL_TIDAK_ANEMIA,
            'probabilitas_anemia' => round($probabilities[1], 6),
        ];
    }

    /**
     * @return array{0: list<array<string, int>>, 1: list<int>}
     */
    private function trainingData(): array
    {
        $rows = [];
        $labels = [];

        TrainingRecord::query()->orderBy('id')->each(function (TrainingRecord $record) use (&$rows, &$labels): void {
            $rows[] = collect(self::FEATURES)
                ->mapWithKeys(fn (string $feature): array => [$feature => (int) $record->{$feature}])
                ->all();
            $labels[] = (int) $record->label;
        });

        return [$rows, $labels];
    }
}