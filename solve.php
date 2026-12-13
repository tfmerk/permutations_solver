<?php

class PermutationSolver
{
    private array $permutations;
    private array $compiledTerms;
    private array $reference;

    public function __construct(string $jsonFile)
    {
        $this->permutations = json_decode(
            file_get_contents($jsonFile),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    }

    public function solve(array $terms): array
{
    $this->compile($terms);

    $results = [];

    $total = count($this->permutations);
    $startTime = microtime(true);

    $checked = 0;
    $lastUpdate = 0;

    foreach ($this->permutations as $permutation) {

        $valid = true;

        foreach ($this->compiledTerms as $term) {

            $a = $this->calculateNumber($term['left'][0], $permutation);
            $b = $this->calculateNumber($term['left'][1], $permutation);
            $expected = $this->calculateNumber($term['right'], $permutation);

            $actual = match ($term['operator']) {
                '+' => $a + $b,
                '-' => $a - $b,
                '*' => $a * $b,
                '/' => $a / $b,
            };

            if ($actual !== $expected) {
                $valid = false;
                break;
            }
        }

        if ($valid) {
            $results[] = [
                'permutation' => $permutation
            ];
        }

        $checked++;

        // Fortschritt alle 10.000 Durchläufe aktualisieren
        if ($checked - $lastUpdate >= 10000 || $checked === $total) {

            $lastUpdate = $checked;

            $elapsed = microtime(true) - $startTime;

            $percent = ($checked / $total) * 100;

            $speed = $checked / max($elapsed, 0.001);

            $remaining = ($total - $checked) / max($speed, 0.001);

            $formatTime = function ($seconds) {
                return gmdate('H:i:s', (int)$seconds);
            };

            printf(
                "\rFortschritt: %.2f%% | %s / %s | Laufzeit: %s | Restzeit: %s | Lösungen: %d",
                $percent,
                number_format($checked),
                number_format($total),
                $formatTime($elapsed),
                $formatTime($remaining),
                count($results)
            );

            flush();
        }
    }

    echo PHP_EOL;

    return $results;
}    /**
     * Terme einmalig vorbereiten
     */
    private function compile(array $terms): void
    {
        $this->compiledTerms = [];

        // Erster Operand der ersten Gleichung
        preg_match(
            '/^\s*([A-J]+)\s*[+\-*]/',
            $terms[0],
            $matches
        );

        $this->reference = str_split($matches[1]);

        foreach ($terms as $term) {

            if (!preg_match(
                '/^\s*([A-J_]+)\s*([+\-*])\s*([A-J_]+)\s*=\s*([A-J_]+)\s*$/',
                $term,
                $matches
            )) {
                throw new InvalidArgumentException(
                    "Ungültiger Term: $term"
                );
            }

            $this->compiledTerms[] = [
                'left' => [
                    str_split($matches[1]),
                    str_split($matches[3])
                ],
                'operator' => $matches[2],
                'right' => str_split($matches[4])
            ];
        }
    }

    /**
     * Variablen in eine Zahl umwandeln
     */
    private function calculateNumber(
        array $characters,
        array $permutation
    ): int {

        $number = '';

        foreach ($characters as $position => $character) {

            if ($character === '_') {
                $character = $this->reference[$position];
            }

            $number .= $permutation[$character];
        }

        return (int)$number;
    }
}


$solver = new PermutationSolver('permutations.json');

$results = $solver->solve([
    'CBD - BAD = JBA', // zeile 1
    'ABE + FIC = FHD', // zeile 2
    'CCI - GDE = HFD', // zeile 3
    'CBD + ABE = CCI', // spalte 1
    'BAD - FIC = GDE', // spalte 2
    'JBA + FHD = HFD', // spalte 3
]);

echo count($results);

print_r($results);
