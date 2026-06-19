<?php

namespace App\Services;

use App\Models\Prodi;

class TopsisService
{
    // decisionMatrix: [id_prodi => [c1, c2, c3]]
    // weights: [w1,w2,w3]
    public function run(array $decisionMatrix, array $weights): array
    {
        return $this->calculate($decisionMatrix, $weights)['results'];
    }

    public function runWithDetails(array $decisionMatrix, array $weights): array
    {
        return $this->calculate($decisionMatrix, $weights);
    }

    protected function calculate(array $decisionMatrix, array $weights): array //method calculate() adalah inti perhitungan TOPSIS.
    {
        $prodis = array_keys($decisionMatrix);
        $nCriteria = count(current($decisionMatrix));

        // normalisasi matriks keputusan.
        $denom = array_fill(0, $nCriteria, 0.0);
        foreach ($decisionMatrix as $row) {
            for ($j = 0; $j < $nCriteria; $j++) {
                $denom[$j] += pow((float)$row[$j], 2);
            }
        }
        for ($j = 0; $j < $nCriteria; $j++) $denom[$j] = sqrt($denom[$j]) ?: 1;

        $r = [];
        foreach ($decisionMatrix as $id => $row) {
            $r[$id] = [];
            for ($j = 0; $j < $nCriteria; $j++) {
                $r[$id][$j] = $row[$j] / $denom[$j];
            }
        }

        // matriks normalisasi dikali bobot AHP.
        $v = [];
        foreach ($r as $id => $row) {
            $v[$id] = [];
            for ($j = 0; $j < $nCriteria; $j++) {
                $v[$id][$j] = $row[$j] * $weights[$j];
            }
        }

        // menentukan solusi ideal positif dan negatif.
        $idealPos = array_fill(0, $nCriteria, -INF);
        $idealNeg = array_fill(0, $nCriteria, INF);
        foreach ($v as $row) {
            for ($j = 0; $j < $nCriteria; $j++) {
                $idealPos[$j] = max($idealPos[$j], $row[$j]);
                $idealNeg[$j] = min($idealNeg[$j], $row[$j]);
            }
        }

        // menghitung jarak D+ dan D-.
        $dPos = [];
        $dNeg = [];
        foreach ($v as $id => $row) {
            $sumPos = 0;
            $sumNeg = 0;
            for ($j = 0; $j < $nCriteria; $j++) {
                $sumPos += pow($row[$j] - $idealPos[$j], 2);
                $sumNeg += pow($row[$j] - $idealNeg[$j], 2);
            }
            $dPos[$id] = sqrt($sumPos);
            $dNeg[$id] = sqrt($sumNeg);
        }

        // menghitung nilai preferensi.
        $preference = [];
        foreach ($v as $id => $row) {
            $preference[$id] = $dNeg[$id] / (($dPos[$id] + $dNeg[$id]) ?: 1);
        }

        // melakukan ranking.
        arsort($preference);
        $rank = 1;
        $results = [];
        foreach ($preference as $id => $value) {
            $results[] = [
                'id_prodi' => $id,
                'nilai_preferensi' => $value,
                'ranking' => $rank++,
            ];
        }

        return [
            'criteria' => ['Nilai Rapor', 'Mapel Pendukung', 'Kuesioner'],
            'weights' => $weights,
            'decision_matrix' => $decisionMatrix,
            'denominator' => $denom,
            'normalized_matrix' => $r,
            'weighted_matrix' => $v,
            'ideal_positive' => $idealPos,
            'ideal_negative' => $idealNeg,
            'distance_positive' => $dPos,
            'distance_negative' => $dNeg,
            'preferences' => $preference,
            'results' => $results,
        ];
    }

    // membuat matriks keputusan dari data siswa.
    public function buildDecisionMatrixForStudent($siswa)
    {
        // $siswa is App\Models\Siswa
        $matrix = [];
        $prodis = Prodi::with('mapel','pertanyaan')->get();

        $raporModel = $siswa->nilaiRapor;
        $raporAvg = $raporModel ? $raporModel->average() : null;

        foreach ($prodis as $prodi) {
            // mapel pendukung: compute per-mapel averages across semester 3..5 ignoring nulls
            $mapelIds = $prodi->mapel->pluck('id')->toArray();
            $mapelValues = $siswa->nilaiMapel()->whereIn('mapel_id', $mapelIds)->get();

            $mapelAverages = [];
            foreach ($mapelIds as $mpId) {
                $nm = $mapelValues->where('mapel_id', $mpId)->first();
                if (!$nm) continue;
                $vals = [];
                if ($nm->semester_3 !== null) $vals[] = (float)$nm->semester_3;
                if ($nm->semester_4 !== null) $vals[] = (float)$nm->semester_4;
                if ($nm->semester_5 !== null) $vals[] = (float)$nm->semester_5;
                if (count($vals)) {
                    $mapelAverages[] = array_sum($vals) / count($vals);
                }
            }
            if (count($mapelAverages)) {
                $mapelScore = array_sum($mapelAverages) / count($mapelAverages);
            } else {
                $mapelScore = null; // missing
            }

            // kuesioner: average jawaban siswa untuk pertanyaan yang diklasifikasikan ke prodi ini
            $questionIds = $prodi->pertanyaan->pluck('id')->toArray();
            $jawab = $siswa->jawabanKuesioner()->whereIn('pertanyaan_id', $questionIds)->get();
            if ($questionIds && $jawab->count()) {
                $kuesionerAvg = $jawab->avg('nilai_jawaban');
                $kuesionerScore = (float) $kuesionerAvg;
            } else {
                $kuesionerScore = null;
            }

            $matrix[$prodi->id] = [
                $raporAvg === null ? null : (float)$raporAvg,
                $mapelScore === null ? null : (float)$mapelScore,
                $kuesionerScore === null ? null : (float)$kuesionerScore,
            ];
        }

        // impute missing values per criterion with column mean (excluding nulls)
        $nCriteria = 3;
        $colMeans = [];
        for ($j = 0; $j < $nCriteria; $j++) {
            $sum = 0.0; $count = 0;
            foreach ($matrix as $row) {
                if ($row[$j] !== null) { $sum += $row[$j]; $count++; }
            }
            $colMeans[$j] = $count ? ($sum / $count) : 0;
        }
        foreach ($matrix as $id => $row) {
            for ($j = 0; $j < $nCriteria; $j++) {
                if ($row[$j] === null) $matrix[$id][$j] = $colMeans[$j];
            }
        }

        return $matrix;
    }
}
