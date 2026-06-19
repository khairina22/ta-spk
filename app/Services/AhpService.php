<?php

namespace App\Services;

class AhpService
{
    // Accept a square matrix (2D array) representing pairwise comparisons
    public function computeWeights(array $matrix): array //method computeWeights() menerima matriks perbandingan berpasangan.
    {
        $n = count($matrix);
        // column sum
        $colSum = array_fill(0, $n, 0.0); //menghitung jumlah tiap kolom.
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSum[$j] += $matrix[$i][$j];
            }
        }

        // normalisasi matriks.
        $normalized = [];
        for ($i = 0; $i < $n; $i++) {
            $normalized[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $matrix[$i][$j] / ($colSum[$j] ?: 1);
            }
        }

        $weights = []; //menghitung bobot/prioritas dari rata-rata baris.
        for ($i = 0; $i < $n; $i++) {
            $weights[$i] = array_sum($normalized[$i]) / $n;
        }

        // menghitung konsistensi: lambda_max, CI, dan CR.
        $lambdaMax = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $rowSum += $matrix[$i][$j] * $weights[$j];
            }
            $lambdaMax += $rowSum / $weights[$i];
        }
        $lambdaMax = $lambdaMax / $n;

        $ci = ($lambdaMax - $n) / ($n - 1);
        $ri = $this->randomIndex($n);
        $cr = $ri ? $ci / $ri : 0;

        return [
            'matrix' => $matrix,
            'column_sum' => $colSum,
            'normalized' => $normalized,
            'weights' => $weights,
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
        ];
    }

    protected function randomIndex($n) //nilai RI untuk menghitung CR.
    {
        $ri = [1 => 0, 2 => 0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49];
        return $ri[$n] ?? 1.49;
    }
}
