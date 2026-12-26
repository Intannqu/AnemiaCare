<?php

use App\Services\NaiveBayes\GaussianNaiveBayes;

it('uses gaussian for age and laplace 1/N for nominal attributes', function () {
    $rows = [['usia' => 10, 'pucat' => 1], ['usia' => 20, 'pucat' => 1], ['usia' => 40, 'pucat' => 0], ['usia' => 60, 'pucat' => 0]];
    $parameters = (new GaussianNaiveBayes(['usia'], ['pucat']))->fit($rows, [1, 1, 0, 0])->toArray();

    expect($parameters['gaussian'][1]['usia']['mean'])->toEqualWithDelta(15, 1e-12)
        ->and($parameters['gaussian'][1]['usia']['std'])->toEqualWithDelta(sqrt(50), 1e-12)
        ->and($parameters['likelihoods'][1]['pucat'])->toEqualWithDelta(2.25 / 2.5, 1e-12);
});
