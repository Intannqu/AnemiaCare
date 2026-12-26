<?php

namespace Database\Seeders;

use App\Models\TrainingRecord;
use Illuminate\Database\Seeder;
use RuntimeException;
use ZipArchive;

class TrainingRecordSeeder extends Seeder
{
    /** Judul kolom di Excel => [kolom database, pemetaan nilai]. */
    private const COLUMNS = [
        'jenis kelamin' => ['jenis_kelamin', ['laki-laki' => 1, 'perempuan' => 0]],
        'kelmehan & kelelahan' => ['kelemahan_kelelahan', ['ya' => 1, 'tidak' => 0]],
        'jantung berdebar' => ['jantung_berdebar', ['ya' => 1, 'tidak' => 0]],
        'sesak nafas' => ['sesak_napas', ['ya' => 1, 'tidak' => 0]],
        'pucat' => ['pucat', ['ya' => 1, 'tidak' => 0]],
        'pusing' => ['pusing', ['ya' => 1, 'tidak' => 0]],
        'hipotensi' => ['hipotensi', ['ya' => 1, 'tidak' => 0]],
        'perubahan warna tinja' => ['perubahan_warna_tinja', ['ya' => 1, 'tidak' => 0]],
        'diagnoasa' => ['label', ['anemia' => 1, 'non anemia' => 0]],
    ];

    /**
     * Impor data latih dan data uji (sama dengan yang dipakai di RapidMiner).
     */
    public function run(): void
    {
        $records = [
            ...$this->read('data/DATA_TRAINING.xlsx', 'latih'),
            ...$this->read('data/DATA_TESTING.xlsx', 'uji'),
        ];

        TrainingRecord::query()->truncate();

        foreach (array_chunk($records, 100) as $chunk) {
            TrainingRecord::query()->insert($chunk);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function read(string $file, string $type): array
    {
        $rows = $this->readXlsx(database_path($file));
        $header = array_map(fn (string $name): string => strtolower(trim($name)), array_shift($rows) ?? []);
        $records = [];

        foreach ($rows as $number => $cells) {
            $row = [];

            foreach ($header as $column => $name) {
                $row[$name] = trim($cells[$column] ?? '');
            }

            $record = ['nomor_urut' => (int) $row['no'], 'usia' => (int) $row['usia']];

            foreach (self::COLUMNS as $excel => [$field, $values]) {
                $value = strtolower($row[$excel] ?? '');

                if (! isset($values[$value])) {
                    throw new RuntimeException("{$file} baris ".($number + 2).": nilai kolom '{$excel}' tidak dikenali.");
                }

                $record[$field] = $values[$value];
            }

            $records[] = [
                ...$record,
                'diagnosis_asli' => $row['diagnoasa'],
                'jenis_data' => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $records;
    }

    /**
     * Baca sheet pertama file .xlsx tanpa library tambahan.
     *
     * @return list<array<int, string>>
     */
    private function readXlsx(string $path): array
    {
        $zip = new ZipArchive;

        if (! is_readable($path) || $zip->open($path) !== true) {
            throw new RuntimeException("Berkas Excel tidak bisa dibuka: {$path}");
        }

        $strings = [];

        if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            foreach (simplexml_load_string($xml)->si as $item) {
                $strings[] = dom_import_simplexml($item)->textContent;
            }
        }

        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheet === false) {
            throw new RuntimeException("Sheet pertama tidak ditemukan: {$path}");
        }

        $rows = [];

        foreach (simplexml_load_string($sheet)->sheetData->row as $line) {
            $cells = [];

            foreach ($line->c as $cell) {
                $column = 0;

                foreach (str_split(rtrim((string) $cell['r'], '0123456789')) as $letter) {
                    $column = $column * 26 + ord($letter) - 64;
                }

                $cells[$column - 1] = match ((string) $cell['t']) {
                    's' => $strings[(int) $cell->v],
                    'inlineStr' => dom_import_simplexml($cell->is)->textContent,
                    default => (string) $cell->v,
                };
            }

            if (implode('', $cells) !== '') {
                $rows[] = $cells;
            }
        }

        return $rows;
    }
}
