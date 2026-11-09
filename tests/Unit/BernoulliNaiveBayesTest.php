<?php

use App\Services\NaiveBayes\BernoulliNaiveBayes;

it('learns priors and smoothed likelihoods from the training data', function () {
    $model = (new BernoulliNaiveBayes(['a'], 1.0))->fit(
        [['a' => 1], ['a' => 1], ['a' => 0], ['a' => 0]],
        [1, 1, 0, 0],
    );

    $parameters = $model->toArray();

    expect($parameters['priors'][1])->toBe(0.5)
        ->and($parameters['likelihoods'][1]['a'])->toBe(0.75)
        ->and($parameters['likelihoods'][0]['a'])->toBe(0.25)
        ->and($model->predictProbabilities(['a' => 1])[1])->toEqualWithDelta(0.75, 1e-12)
        ->and($model->predict(['a' => 1]))->toBe(1)
        ->and($model->predict(['a' => 0]))->toBe(0);
});

it('avoids zero probabilities for symptoms never seen in a class', function () {
    $model = (new BernoulliNaiveBayes(['tinja'], 1.0))->fit(
        [['tinja' => 1], ['tinja' => 1], ['tinja' => 0], ['tinja' => 0]],
        [1, 1, 0, 0],
    );

    $probabilities = $model->predictProbabilities(['tinja' => 1]);

    expect($model->toArray()['likelihoods'][0]['tinja'])->toBeGreaterThan(0.0)
        ->and(array_sum($probabilities))->toEqualWithDelta(1.0, 1e-12);
});

it('gives the same predictions after the parameters are stored and restored', function () {
    $rows = [['a' => 1, 'b' => 0], ['a' => 1, 'b' => 1], ['a' => 0, 'b' => 1], ['a' => 0, 'b' => 0]];
    $model = (new BernoulliNaiveBayes(['a', 'b'], 0.5))->fit($rows, [1, 1, 0, 0]);

    $restored = BernoulliNaiveBayes::fromArray(json_decode(json_encode($model->toArray()), true));

    foreach ($rows as $row) {
        expect($restored->predictProbabilities($row)[1])->toEqualWithDelta($model->predictProbabilities($row)[1], 1e-12);
    }
});

it('rejects training data that is empty, single-class, or not binary', function () {
    $model = new BernoulliNaiveBayes(['a']);

    expect(fn () => $model->fit([], []))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $model->fit([['a' => 1], ['a' => 0]], [1, 1]))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $model->fit([['a' => 2], ['a' => 0]], [1, 0]))->toThrow(InvalidArgumentException::class);
});

it('refuses to predict before it has been trained', function () {
    (new BernoulliNaiveBayes(['a']))->predict(['a' => 1]);
})->throws(LogicException::class);
