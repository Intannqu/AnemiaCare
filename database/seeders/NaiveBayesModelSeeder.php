<?php

namespace Database\Seeders;

use App\Services\AnemiaClassifier;
use Illuminate\Database\Seeder;

class NaiveBayesModelSeeder extends Seeder
{
    /**
     * Latih model Naive Bayes dari data yang sudah diimpor.
     */
    public function run(AnemiaClassifier $classifier): void
    {
        $classifier->train();
    }
}
