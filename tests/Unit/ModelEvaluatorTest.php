<?php

use App\Services\NaiveBayes\ModelEvaluator;

it('splits each class proportionally without overlap', function () {
    $labels = [...array_fill(0, 60, 1), ...array_fill(0, 40, 0)];

    $split = (new ModelEvaluator)->stratifiedSplit($labels, 0.8, 42);

    $trainLabels = array_map(fn (int $i): int => $labels[$i], $split['train']);

    expect($split['train'])->toHaveCount(80)
        ->and($split['test'])->toHaveCount(20)
        ->and(array_intersect($split['train'], $split['test']))->toBe([])
        ->and(array_sum($trainLabels))->toBe(48);
});

it('produces the same split for the same seed', function () {
    $labels = [...array_fill(0, 30, 1), ...array_fill(0, 30, 0)];
    $evaluator = new ModelEvaluator;

    expect($evaluator->stratifiedSplit($labels, 0.7, 7))->toBe($evaluator->stratifiedSplit($labels, 0.7, 7))
        ->and($evaluator->stratifiedSplit($labels, 0.7, 7))->not->toBe($evaluator->stratifiedSplit($labels, 0.7, 8));
});

it('computes accuracy, precision and recall from the confusion matrix', function () {
    $evaluator = new ModelEvaluator;

    $matrix = $evaluator->confusionMatrix([1, 1, 1, 0, 0, 0], [1, 1, 0, 0, 0, 1]);
    $metrics = $evaluator->metrics($matrix);

    expect($matrix)->toBe(['tp' => 2, 'fp' => 1, 'fn' => 1, 'tn' => 2])
        ->and($metrics['accuracy'])->toEqualWithDelta(4 / 6, 1e-12)
        ->and($metrics['precision'])->toEqualWithDelta(2 / 3, 1e-12)
        ->and($metrics['recall'])->toEqualWithDelta(2 / 3, 1e-12);
});

it('does not divide by zero when nothing is predicted positive', function () {
    $evaluator = new ModelEvaluator;

    $metrics = $evaluator->metrics($evaluator->confusionMatrix([1, 0], [0, 0]));

    expect($metrics['precision'])->toBe(0.0)->and($metrics['recall'])->toBe(0.0)->and($metrics['f1'])->toBe(0.0);
});
