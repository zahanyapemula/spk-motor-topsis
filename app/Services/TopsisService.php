<?php

namespace App\Services;

class TopsisService
{
    /**
     * Perform TOPSIS calculation.
     *
     * @param array $alternatives Array of alternatives
     * @param array $criteria Array of criteria (with atribut 'benefit'|'cost', bobot)
     * @param array $matrix Map of [alt_id => [crit_id => value]]
     * @return array
     */
    public function calculate(array $alternatives, array $criteria, array $matrix): array
    {
        if (empty($alternatives) || empty($criteria)) {
            return [
                'matrix_raw' => [],
                'matrix_r' => [],
                'matrix_y' => [],
                'ideal_positive' => [],
                'ideal_negative' => [],
                'distances' => [],
                'ranking' => [],
            ];
        }

        // Calculate divisor for each criterion: sqrt(sum(x_ij^2))
        $divisors = [];
        $totalWeight = 0;
        foreach ($criteria as $c) {
            $totalWeight += (float) $c['bobot'];
        }

        foreach ($criteria as $c) {
            $cid = $c['id'];
            $sumSq = 0;
            foreach ($alternatives as $a) {
                $aid = $a['id'];
                $val = (float) ($matrix[$aid][$cid] ?? 0);
                $sumSq += $val * $val;
            }
            $divisors[$cid] = sqrt($sumSq) ?: 1.0;
        }

        // 1 & 2. Normalized matrix R & Weighted Normalized matrix Y
        $matrixR = [];
        $matrixY = [];

        foreach ($alternatives as $a) {
            $aid = $a['id'];
            foreach ($criteria as $c) {
                $cid = $c['id'];
                $val = (float) ($matrix[$aid][$cid] ?? 0);
                $r = $val / $divisors[$cid];
                $matrixR[$aid][$cid] = $r;

                // Use raw weight W_j so Y, A+, A-, D+, D-, and V match the report tables.
                $w = (float) ($c['bobot'] ?? 0);
                if ($w <= 0) {
                    $w = (float) ($c['bobot_desimal'] ?? 0);
                }
                $matrixY[$aid][$cid] = $r * $w;
            }
        }

        // 3. Ideal Positive (A+) & Ideal Negative (A-)
        $idealPos = [];
        $idealNeg = [];

        foreach ($criteria as $c) {
            $cid = $c['id'];
            $isBenefit = strtolower($c['atribut']) === 'benefit';
            $colValues = [];
            foreach ($alternatives as $a) {
                $aid = $a['id'];
                $colValues[] = $matrixY[$aid][$cid];
            }

            if ($isBenefit) {
                $idealPos[$cid] = max($colValues);
                $idealNeg[$cid] = min($colValues);
            } else {
                $idealPos[$cid] = min($colValues);
                $idealNeg[$cid] = max($colValues);
            }
        }

        // 4. Distance D+ & D- and Preference Value V
        $ranking = [];
        $distances = [];

        foreach ($alternatives as $a) {
            $aid = $a['id'];
            $dPlusSq = 0;
            $dMinusSq = 0;

            foreach ($criteria as $c) {
                $cid = $c['id'];
                $y = $matrixY[$aid][$cid];
                $dPlusSq += pow($y - $idealPos[$cid], 2);
                $dMinusSq += pow($y - $idealNeg[$cid], 2);
            }

            $dPlus = sqrt($dPlusSq);
            $dMinus = sqrt($dMinusSq);
            $denom = $dPlus + $dMinus;
            $v = $denom > 0 ? ($dMinus / $denom) : 0;

            $distances[$aid] = [
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'nilai_v' => $v,
            ];

            $ranking[] = [
                'alternatif_id' => $aid,
                'kode' => $a['kode'],
                'nama' => $a['nama'],
                'varian' => $a['varian'] ?? '',
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'nilai_v' => $v,
            ];
        }

        // Sort descending by nilai_v
        usort($ranking, function ($x, $y) {
            return $y['nilai_v'] <=> $x['nilai_v'];
        });

        foreach ($ranking as $index => &$item) {
            $item['peringkat'] = $index + 1;
        }

        return [
            'matrix_raw' => $matrix,
            'matrix_r' => $matrixR,
            'matrix_y' => $matrixY,
            'ideal_positive' => $idealPos,
            'ideal_negative' => $idealNeg,
            'distances' => $distances,
            'ranking' => $ranking,
        ];
    }
}
