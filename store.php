<?php

$variables = range('A', 'J');
$digits = range(0, 9);
$permutations = [];

function generatePermutations($variables, $digits, &$permutations, $result = []) {
    if (empty($variables)) {
        $permutations[] = $result;
        return;
    }

    $variable = array_shift($variables);

    foreach ($digits as $key => $digit) {
        $remaining = $digits;
        unset($remaining[$key]);

        $newResult = $result;
        $newResult[$variable] = $digit;

        generatePermutations(
            $variables,
            array_values($remaining),
            $permutations,
            $newResult
        );
    }
}

generatePermutations($variables, $digits, $permutations);

file_put_contents(
    'permutations.json',
    json_encode($permutations, JSON_PRETTY_PRINT)
);

echo "Gespeichert: " . count($permutations);
