<?php

namespace App\Services;

class TopsisExcelExportService
{
    /**
     * Style indices in xl/styles.xml:
     * 0: default
     * 1: title (bold 12pt)
     * 2: subtitle (italic 10pt muted)
     * 3: header navy (#1F3864, white bold)
     * 4: data cell (bordered)
     * 5: highlight blue (#D9E2F3, bold, bordered)
     * 6: highlight green (#E2EFDA, bold, bordered)
     * 7: section title (bold 11pt)
     */
    public function generate($alternatives, $criteria, array $matrix, array $calculation, $weightTests = null): string
    {
        $alts = $alternatives->values();
        $crits = $criteria->values();
        $m = $alts->count();
        $n = $crits->count();

        $sheets = [];

        // =========================================================
        // 1. SHEET: Bobot
        // =========================================================
        $bobotStartRow = 5;
        $bobotEndRow = $bobotStartRow + $m * 0 + $n - 1; // 5 .. 4+n
        $bobotTotalRow = $bobotEndRow + 1;

        $bobotRows = [];
        $bobotRows[1] = [$this->cell('Bobot Kriteria', 1)];
        $bobotRows[2] = [$this->cell('W = bobot kriteria aktif pada sistem. Persentase dihitung otomatis dari total bobot.', 2)];
        $bobotRows[4] = [
            $this->cell('Kode', 3),
            $this->cell('Kriteria', 3),
            $this->cell('Atribut', 3),
            $this->cell('Tipe Input', 3),
            $this->cell('Bobot W', 3),
            $this->cell('Persentase', 3),
        ];

        foreach ($crits as $idx => $c) {
            $r = $bobotStartRow + $idx;
            $bobotRows[$r] = [
                $this->cell($c->kode, 4),
                $this->cell($c->nama, 4),
                $this->cell(ucfirst(strtolower($c->atribut)), 4),
                $this->cell($c->tipe_input === 'skor_1_5' ? 'Skor 1-5' : 'Angka', 4),
                $this->num((float) $c->bobot, 4, '0.00'),
                $this->formula("E{$r}/SUM(\$E\${$bobotStartRow}:\$E\${$bobotEndRow})", (float) $c->bobot_desimal, 4, '0.0%'),
            ];
        }

        if ($n > 0) {
            $bobotRows[$bobotTotalRow] = [
                $this->cell('Total', 5),
                $this->cell('', 5),
                $this->cell('', 5),
                $this->cell('', 5),
                $this->formula("SUM(E{$bobotStartRow}:E{$bobotEndRow})", (float) $crits->sum('bobot'), 5, '0.00'),
                $this->formula("SUM(F{$bobotStartRow}:F{$bobotEndRow})", 1.0, 5, '0.0%'),
            ];
        }
        $sheets[] = ['name' => 'Bobot', 'rows' => $bobotRows];

        // =========================================================
        // 2. SHEET: Matriks Keputusan
        // =========================================================
        $altStartRow = 8;
        $altEndRow = $altStartRow + $m - 1;
        $lastCritCol = $this->colLetter(2 + $n - 1); // C is index 2

        $mkRows = [];
        $mkRows[1] = [$this->cell('Matriks Keputusan (X)', 1)];
        $mkRows[2] = [$this->cell('Nilai tiap alternatif (baris) pada tiap kriteria (kolom). Atribut dan bobot diambil dari sheet Bobot.', 2)];

        $headerMK = [$this->cell('Kode', 3), $this->cell('Alternatif', 3)];
        $rowAtribut = [$this->cell('Atribut', 5), $this->cell('', 5)];
        $rowBobot = [$this->cell('Bobot W', 5), $this->cell('', 5)];

        foreach ($crits as $idx => $c) {
            $col = $this->colLetter(2 + $idx);
            $bRow = $bobotStartRow + $idx;
            $headerMK[] = $this->cell($c->kode . ' - ' . $c->nama, 3);
            $rowAtribut[] = $this->formula("Bobot!\$C\${$bRow}", ucfirst(strtolower($c->atribut)), 5);
            $rowBobot[] = $this->formula("Bobot!\$E\${$bRow}", (float) $c->bobot, 5, '0.00');
        }
        $mkRows[5] = $headerMK;
        $mkRows[6] = $rowAtribut;
        $mkRows[7] = $rowBobot;

        foreach ($alts as $aIdx => $a) {
            $r = $altStartRow + $aIdx;
            $row = [
                $this->cell($a->kode, 4),
                $this->cell($a->nama . ($a->varian ? ' (' . $a->varian . ')' : ''), 4),
            ];
            foreach ($crits as $c) {
                $val = (float) ($matrix[$a->id][$c->id] ?? 0);
                $fmt = $c->tipe_input === 'skor_1_5' ? '0' : '#,##0.##';
                $row[] = $this->num($val, 4, $fmt);
            }
            $mkRows[$r] = $row;
        }
        $sheets[] = ['name' => 'Matriks Keputusan', 'rows' => $mkRows];

        // =========================================================
        // 3. SHEET: 1 Normalisasi
        // =========================================================
        $rRows = [];
        $rRows[1] = [$this->cell('Tahap 1: Matriks Ternormalisasi (R)', 1)];
        $rRows[2] = [$this->cell('r_ij = x_ij / akar(jumlah kuadrat kolom j). Tujuan: menyamakan skala semua kriteria.', 2)];

        $headerCrit = [$this->cell('Kode', 3), $this->cell('Alternatif', 3)];
        $rowPembagi = [$this->cell('Pembagi', 5), $this->cell('akar(jumlah kuadrat)', 5)];

        foreach ($crits as $idx => $c) {
            $col = $this->colLetter(2 + $idx);
            $headerCrit[] = $this->cell($c->kode, 3);
            $sumSq = 0.0;
            foreach ($alts as $a) {
                $v = (float) ($matrix[$a->id][$c->id] ?? 0);
                $sumSq += $v * $v;
            }
            $div = sqrt($sumSq) ?: 1.0;
            $rowPembagi[] = $this->formula("SQRT(SUMSQ('Matriks Keputusan'!{$col}{$altStartRow}:{$col}{$altEndRow}))", $div, 5, '#,##0.0000');
        }
        $rRows[5] = $headerCrit;
        $rRows[6] = $rowPembagi;

        foreach ($alts as $aIdx => $a) {
            $r = $altStartRow + $aIdx;
            $row = [
                $this->cell($a->kode, 4),
                $this->formula("'Matriks Keputusan'!B{$r}", $a->nama, 4),
            ];
            foreach ($crits as $cIdx => $c) {
                $col = $this->colLetter(2 + $cIdx);
                $valR = (float) ($calculation['matrix_r'][$a->id][$c->id] ?? 0);
                $row[] = $this->formula("'Matriks Keputusan'!{$col}{$r}/{$col}\$6", $valR, 4, '0.0000');
            }
            $rRows[$r] = $row;
        }
        $sheets[] = ['name' => '1 Normalisasi', 'rows' => $rRows];

        // =========================================================
        // 4. SHEET: 2 Terbobot
        // =========================================================
        $yRows = [];
        $yRows[1] = [$this->cell('Tahap 2: Matriks Ternormalisasi Terbobot (Y)', 1)];
        $yRows[2] = [$this->cell('y_ij = w_j x r_ij. Tujuan: memasukkan tingkat kepentingan tiap kriteria.', 2)];
        $yRows[5] = $headerCrit;

        $rowBobotY = [$this->cell('Bobot W', 5), $this->cell('', 5)];
        foreach ($crits as $cIdx => $c) {
            $col = $this->colLetter(2 + $cIdx);
            $rowBobotY[] = $this->formula("'Matriks Keputusan'!{$col}7", (float) $c->bobot, 5, '0.00');
        }
        $yRows[6] = $rowBobotY;

        foreach ($alts as $aIdx => $a) {
            $r = $altStartRow + $aIdx;
            $row = [
                $this->cell($a->kode, 4),
                $this->formula("'Matriks Keputusan'!B{$r}", $a->nama, 4),
            ];
            foreach ($crits as $cIdx => $c) {
                $col = $this->colLetter(2 + $cIdx);
                $valY = (float) ($calculation['matrix_y'][$a->id][$c->id] ?? 0);
                $row[] = $this->formula("{$col}\$6*'1 Normalisasi'!{$col}{$r}", $valY, 4, '0.0000');
            }
            $yRows[$r] = $row;
        }
        $sheets[] = ['name' => '2 Terbobot', 'rows' => $yRows];

        // =========================================================
        // 5. SHEET: 3 Solusi Ideal
        // =========================================================
        $idealRows = [];
        $idealRows[1] = [$this->cell('Tahap 3: Solusi Ideal Positif (A+) dan Negatif (A-)', 1)];
        $idealRows[2] = [$this->cell('Benefit: A+ = MAX kolom, A- = MIN kolom. Cost: kebalikannya (A+ = MIN, A- = MAX).', 2)];

        $rowIdealAtr = [$this->cell('Atribut', 5), $this->cell('', 5)];
        $rowIdealHdr = [$this->cell('Kode', 3), $this->cell('Solusi', 3)];
        $rowAPlus = [$this->cell('A+', 6), $this->cell('Ideal positif (terbaik)', 6)];
        $rowANeg = [$this->cell('A-', 4), $this->cell('Ideal negatif (terburuk)', 4)];

        foreach ($crits as $cIdx => $c) {
            $col = $this->colLetter(2 + $cIdx);
            $rowIdealAtr[] = $this->formula("'Matriks Keputusan'!{$col}6", ucfirst(strtolower($c->atribut)), 5);
            $rowIdealHdr[] = $this->cell($c->kode, 3);
            $posVal = (float) ($calculation['ideal_positive'][$c->id] ?? 0);
            $negVal = (float) ($calculation['ideal_negative'][$c->id] ?? 0);
            $rowAPlus[] = $this->formula("IF({$col}\$4=\"Benefit\",MAX('2 Terbobot'!{$col}\${$altStartRow}:{$col}\${$altEndRow}),MIN('2 Terbobot'!{$col}\${$altStartRow}:{$col}\${$altEndRow}))", $posVal, 6, '0.0000');
            $rowANeg[] = $this->formula("IF({$col}\$4=\"Benefit\",MIN('2 Terbobot'!{$col}\${$altStartRow}:{$col}\${$altEndRow}),MAX('2 Terbobot'!{$col}\${$altStartRow}:{$col}\${$altEndRow}))", $negVal, 4, '0.0000');
        }
        $idealRows[4] = $rowIdealAtr;
        $idealRows[5] = $rowIdealHdr;
        $idealRows[6] = $rowAPlus;
        $idealRows[7] = $rowANeg;
        $sheets[] = ['name' => '3 Solusi Ideal', 'rows' => $idealRows];

        // =========================================================
        // 6. SHEET: 4 Jarak
        // =========================================================
        $sumCol = $this->colLetter(2 + $n);
        $distCol = $this->colLetter(2 + $n + 1);

        $jarakRows = [];
        $jarakRows[1] = [$this->cell('Tahap 4: Jarak ke Solusi Ideal', 1)];
        $jarakRows[2] = [$this->cell('D+ = akar(jumlah (y_ij - y_j+)^2), D- = akar(jumlah (y_ij - y_j-)^2). Tiap kotak = selisih kuadrat per kriteria.', 2)];
        $jarakRows[4] = [$this->cell('Jarak ke ideal POSITIF (D+)', 7)];

        $hdrDPlus = [$this->cell('Kode', 3), $this->cell('Alternatif', 3)];
        foreach ($crits as $c) {
            $hdrDPlus[] = $this->cell($c->kode, 3);
        }
        $hdrDPlus[] = $this->cell('Jumlah', 3);
        $hdrDPlus[] = $this->cell('D+ (akar)', 3);
        $jarakRows[5] = $hdrDPlus;

        foreach ($alts as $aIdx => $a) {
            $r = $altStartRow + $aIdx;
            $row = [
                $this->cell($a->kode, 4),
                $this->formula("'Matriks Keputusan'!B{$r}", $a->nama, 4),
            ];
            $sumSq = 0.0;
            foreach ($crits as $cIdx => $c) {
                $col = $this->colLetter(2 + $cIdx);
                $y = (float) ($calculation['matrix_y'][$a->id][$c->id] ?? 0);
                $ap = (float) ($calculation['ideal_positive'][$c->id] ?? 0);
                $sq = pow($y - $ap, 2);
                $sumSq += $sq;
                $row[] = $this->formula("('2 Terbobot'!{$col}{$r}-'3 Solusi Ideal'!{$col}\$6)^2", $sq, 4, '0.000000');
            }
            $row[] = $this->formula("SUM(C{$r}:{$lastCritCol}{$r})", $sumSq, 4, '0.000000');
            $row[] = $this->formula("SQRT({$sumCol}{$r})", sqrt($sumSq), 6, '0.0000');
            $jarakRows[$r] = $row;
        }

        $dNegTitleRow = $altEndRow + 2;
        $dNegHdrRow = $dNegTitleRow + 1;
        $dNegStartRow = $dNegHdrRow + 1;
        $jarakRows[$dNegTitleRow] = [$this->cell('Jarak ke ideal NEGATIF (D-)', 7)];

        $hdrDMinus = [$this->cell('Kode', 3), $this->cell('Alternatif', 3)];
        foreach ($crits as $c) {
            $hdrDMinus[] = $this->cell($c->kode, 3);
        }
        $hdrDMinus[] = $this->cell('Jumlah', 3);
        $hdrDMinus[] = $this->cell('D- (akar)', 3);
        $jarakRows[$dNegHdrRow] = $hdrDMinus;

        foreach ($alts as $aIdx => $a) {
            $r = $dNegStartRow + $aIdx;
            $yRow = $altStartRow + $aIdx;
            $row = [
                $this->cell($a->kode, 4),
                $this->formula("'Matriks Keputusan'!B{$yRow}", $a->nama, 4),
            ];
            $sumSq = 0.0;
            foreach ($crits as $cIdx => $c) {
                $col = $this->colLetter(2 + $cIdx);
                $y = (float) ($calculation['matrix_y'][$a->id][$c->id] ?? 0);
                $an = (float) ($calculation['ideal_negative'][$c->id] ?? 0);
                $sq = pow($y - $an, 2);
                $sumSq += $sq;
                $row[] = $this->formula("('2 Terbobot'!{$col}{$yRow}-'3 Solusi Ideal'!{$col}\$7)^2", $sq, 4, '0.000000');
            }
            $row[] = $this->formula("SUM(C{$r}:{$lastCritCol}{$r})", $sumSq, 4, '0.000000');
            $row[] = $this->formula("SQRT({$sumCol}{$r})", sqrt($sumSq), 6, '0.0000');
            $jarakRows[$r] = $row;
        }
        $sheets[] = ['name' => '4 Jarak', 'rows' => $jarakRows];

        // =========================================================
        // 7. SHEET: 5 Preferensi
        // =========================================================
        $prefRows = [];
        $prefRows[1] = [$this->cell('Tahap 5: Nilai Preferensi (V) dan Peringkat', 1)];
        $prefRows[2] = [$this->cell('V_i = D-_i / (D-_i + D+_i). V lebih besar = alternatif lebih dipilih.', 2)];
        $prefRows[5] = [
            $this->cell('Kode', 3),
            $this->cell('Alternatif', 3),
            $this->cell('D+', 3),
            $this->cell('D-', 3),
            $this->cell('Nilai Preferensi (V)', 3),
            $this->cell('Peringkat', 3),
        ];

        $rankByAlt = collect($calculation['ranking'] ?? [])->keyBy('alternatif_id');
        foreach ($alts as $aIdx => $a) {
            $r = $altStartRow + $aIdx;
            $dNegRow = $dNegStartRow + $aIdx;
            $distInfo = $calculation['distances'][$a->id] ?? ['d_plus' => 0, 'd_minus' => 0, 'nilai_v' => 0];
            $rankNum = $rankByAlt->get($a->id)['peringkat'] ?? ($aIdx + 1);

            $prefRows[$r] = [
                $this->cell($a->kode, 4),
                $this->formula("'Matriks Keputusan'!B{$r}", $a->nama, 4),
                $this->formula("'4 Jarak'!{$distCol}{$r}", (float) $distInfo['d_plus'], 4, '0.0000'),
                $this->formula("'4 Jarak'!{$distCol}{$dNegRow}", (float) $distInfo['d_minus'], 4, '0.0000'),
                $this->formula("D{$r}/(D{$r}+C{$r})", (float) $distInfo['nilai_v'], 4, '0.0000'),
                $this->formula("RANK(E{$r},\$E\${$altStartRow}:\$E\${$altEndRow})", (int) $rankNum, 6, '0'),
            ];
        }

        if ($m > 0) {
            $bestRow = $altEndRow + 2;
            $bestName = $calculation['ranking'][0]['nama'] ?? '';
            $prefRows[$bestRow] = [
                $this->cell('Motor terbaik:', 7),
                $this->cell('', 0),
                $this->formula("INDEX(B{$altStartRow}:B{$altEndRow},MATCH(1,F{$altStartRow}:F{$altEndRow},0))", $bestName, 6),
            ];
        }
        $sheets[] = ['name' => '5 Preferensi', 'rows' => $prefRows];

        // =========================================================
        // 8. SHEET: Uji Bobot
        // =========================================================
        $ujiRows = [];
        $ujiRows[1] = [$this->cell('Uji Perubahan Bobot', 1)];
        $ujiRows[2] = [$this->cell('Hanya bobot yang diubah; data motor dan atribut tetap. Tiap skenario dihitung penuh (terbobot -> ideal -> jarak -> V).', 2)];

        $topsis = new TopsisService();
        $scenarios = [];

        // S1: Bobot asli
        $scenarios[] = [
            'name' => 'S1 Bobot asli',
            'weights' => $crits->pluck('bobot', 'id')->toArray(),
        ];
        // S2: Semua sama
        $s2 = [];
        foreach ($crits as $c) $s2[$c->id] = 1.0;
        $scenarios[] = ['name' => 'S2 Semua kriteria sama rata', 'weights' => $s2];

        // S3: Fokus biaya (cost = 5, benefit = 1)
        $s3 = [];
        foreach ($crits as $c) $s3[$c->id] = strtolower($c->atribut) === 'cost' ? 5.0 : 1.0;
        $scenarios[] = ['name' => 'S3 Fokus biaya (Cost = 5; Benefit = 1)', 'weights' => $s3];

        // S4: Fokus skor 1-5 (skor_1_5 = 5, lainnya = 1)
        $s4 = [];
        foreach ($crits as $c) $s4[$c->id] = $c->tipe_input === 'skor_1_5' ? 5.0 : 1.0;
        $scenarios[] = ['name' => 'S4 Fokus kenyamanan & keselamatan (Skor 1-5 = 5; lainnya = 1)', 'weights' => $s4];

        // Append saved user scenarios from riwayat_uji_bobot if provided
        if ($weightTests) {
            foreach ($weightTests as $idx => $wt) {
                $komp = is_array($wt->komposisi ?? null) ? $wt->komposisi : (json_decode($wt->komposisi_bobot_json ?? '[]', true) ?? []);
                $wMap = [];
                foreach ($crits as $c) {
                    $found = collect($komp)->firstWhere('kode', $c->kode);
                    $wMap[$c->id] = $found ? (float) $found['bobot'] : (float) $c->bobot;
                }
                $scenarios[] = ['name' => 'Riwayat: ' . $wt->nama_skenario, 'weights' => $wMap];
            }
        }

        // Summary Header
        $sumHdr = [$this->cell('Skenario', 3)];
        foreach ($alts as $a) $sumHdr[] = $this->cell('V ' . $a->kode, 3);
        foreach ($alts as $a) $sumHdr[] = $this->cell('Rank ' . $a->kode, 3);
        $sumHdr[] = $this->cell('Motor terbaik', 3);
        $ujiRows[4] = $sumHdr;

        $blockStart = 4 + count($scenarios) + 3;
        foreach ($scenarios as $sIdx => $sc) {
            $simCrits = [];
            foreach ($crits as $c) {
                $rowArr = $c->toArray();
                $rowArr['bobot'] = $sc['weights'][$c->id] ?? (float) $c->bobot;
                $simCrits[] = $rowArr;
            }
            $simCalc = $topsis->calculate($alts->toArray(), $simCrits, $matrix);
            $simRankByAlt = collect($simCalc['ranking'])->keyBy('alternatif_id');

            $sumRow = [$this->cell($sc['name'], 4)];
            foreach ($alts as $a) {
                $sumRow[] = $this->num((float) ($simCalc['distances'][$a->id]['nilai_v'] ?? 0), 4, '0.0000');
            }
            foreach ($alts as $a) {
                $sumRow[] = $this->num((int) ($simRankByAlt->get($a->id)['peringkat'] ?? 0), 4, '0');
            }
            $sumRow[] = $this->cell($simCalc['ranking'][0]['nama'] ?? '-', 6);
            $ujiRows[5 + $sIdx] = $sumRow;

            // Detail block for this scenario
            $ujiRows[$blockStart] = [$this->cell($sc['name'], 7)];
            $detHdr = [$this->cell('Kode', 3), $this->cell('Alternatif', 3)];
            foreach ($crits as $c) $detHdr[] = $this->cell($c->kode, 3);
            $detHdr[] = $this->cell('D+', 3);
            $detHdr[] = $this->cell('D-', 3);
            $detHdr[] = $this->cell('V', 3);
            $detHdr[] = $this->cell('Rank', 3);
            $ujiRows[$blockStart + 1] = $detHdr;

            $wRow = [$this->cell('Bobot', 5), $this->cell('', 5)];
            foreach ($crits as $c) $wRow[] = $this->num((float) ($sc['weights'][$c->id] ?? $c->bobot), 5, '0.00');
            $ujiRows[$blockStart + 2] = $wRow;

            foreach ($alts as $aIdx => $a) {
                $r = $blockStart + 3 + $aIdx;
                $dInfo = $simCalc['distances'][$a->id] ?? ['d_plus' => 0, 'd_minus' => 0, 'nilai_v' => 0];
                $rk = $simRankByAlt->get($a->id)['peringkat'] ?? ($aIdx + 1);
                $row = [$this->cell($a->kode, 4), $this->cell($a->nama, 4)];
                foreach ($crits as $c) {
                    $row[] = $this->num((float) ($simCalc['matrix_y'][$a->id][$c->id] ?? 0), 4, '0.0000');
                }
                $row[] = $this->num((float) $dInfo['d_plus'], 4, '0.0000');
                $row[] = $this->num((float) $dInfo['d_minus'], 4, '0.0000');
                $row[] = $this->num((float) $dInfo['nilai_v'], 4, '0.0000');
                $row[] = $this->num((int) $rk, 6, '0');
                $ujiRows[$r] = $row;
            }
            $blockStart += 3 + $m + 2;
        }
        $sheets[] = ['name' => 'Uji Bobot', 'rows' => $ujiRows];

        // =========================================================
        // 9. SHEET: Uji Validasi
        // =========================================================
        $valRows = [];
        $valRows[1] = [$this->cell('Uji Validasi Perhitungan', 1)];
        $valRows[2] = [$this->cell('Pemeriksaan kelengkapan data, konsistensi normalisasi, dan validitas nilai preferensi V.', 2)];
        $valRows[4] = [
            $this->cell('Pemeriksaan', 3),
            $this->cell('Hasil', 3),
            $this->cell('Yang diharapkan', 3),
            $this->cell('Status', 3),
        ];

        $valRows[5] = [
            $this->cell('Total persentase bobot', 4),
            $this->formula("Bobot!F{$bobotTotalRow}", 1.0, 4, '0.0%'),
            $this->num(1.0, 4, '0.0%'),
            $this->formula('IF(ABS(B5-C5)<0.000001,"OK","PERIKSA")', 'OK', 6),
        ];
        $valRows[6] = [
            $this->cell('Jumlah kriteria berstatus Benefit/Cost valid', 4),
            $this->formula("COUNTIF(Bobot!C{$bobotStartRow}:C{$bobotEndRow},\"Benefit\")+COUNTIF(Bobot!C{$bobotStartRow}:C{$bobotEndRow},\"Cost\")", $n, 4, '0'),
            $this->num($n, 4, '0'),
            $this->formula('IF(B6=C6,"OK","PERIKSA")', 'OK', 6),
        ];

        $normChecks = [];
        for ($i = 0; $i < $n; $i++) {
            $col = $this->colLetter(2 + $i);
            $normChecks[] = "ABS(SUMSQ('1 Normalisasi'!{$col}{$altStartRow}:{$col}{$altEndRow})-1)";
        }
        $normExpr = !empty($normChecks) ? ('MAX(' . implode(',', $normChecks) . ')') : '0';
        $valRows[7] = [
            $this->cell('Maks. selisih jumlah kuadrat kolom normalisasi dari 1', 4),
            $this->formula($normExpr, 0.0, 4, '0.0E+00'),
            $this->num(0.0, 4, '0.0E+00'),
            $this->formula('IF(B7<0.000001,"OK","PERIKSA")', 'OK', 6),
        ];
        $valRows[8] = [
            $this->cell('Semua nilai V berada di antara 0 dan 1', 4),
            $this->formula("IF(AND(MIN('5 Preferensi'!E{$altStartRow}:E{$altEndRow})>=0,MAX('5 Preferensi'!E{$altStartRow}:E{$altEndRow})<=1),1,0)", 1, 4, '0'),
            $this->num(1, 4, '0'),
            $this->formula('IF(B8=C8,"OK","PERIKSA")', 'OK', 6),
        ];
        $valRows[9] = [
            $this->cell('Ada nilai V yang sama (seri)?', 4),
            $this->formula("IF(MAX('5 Preferensi'!F{$altStartRow}:F{$altEndRow})={$m},\"Tidak ada seri\",\"Periksa peringkat\")", 'Tidak ada seri', 4),
            $this->cell('Tidak ada seri', 4),
            $this->formula('IF(B9=C9,"OK","PERIKSA")', 'OK', 6),
        ];

        $valRows[12] = [$this->cell('Perbandingan nilai V: Rumus Excel vs Perhitungan Sistem (TopsisService)', 7)];
        $valRows[13] = [
            $this->cell('Alternatif', 3),
            $this->cell('V Excel', 3),
            $this->cell('V Sistem', 3),
            $this->cell('Selisih', 3),
            $this->cell('Status', 3),
        ];
        foreach ($alts as $aIdx => $a) {
            $r = 14 + $aIdx;
            $prefRow = $altStartRow + $aIdx;
            $vSys = (float) ($calculation['distances'][$a->id]['nilai_v'] ?? 0);
            $valRows[$r] = [
                $this->formula("'Matriks Keputusan'!B{$prefRow}", $a->nama, 4),
                $this->formula("'5 Preferensi'!E{$prefRow}", $vSys, 4, '0.000000'),
                $this->num($vSys, 4, '0.000000'),
                $this->formula("B{$r}-C{$r}", 0.0, 4, '0.0E+00'),
                $this->formula("IF(ABS(D{$r})<0.00001,\"OK\",\"PERIKSA\")", 'OK', 6),
            ];
        }
        $sheets[] = ['name' => 'Uji Validasi', 'rows' => $valRows];

        return $this->buildXlsx($sheets);
    }

    private function cell(string $value, int $style = 4): array
    {
        return ['type' => 'str', 'v' => $value, 's' => $style];
    }

    private function num(int|float $value, int $style = 4, ?string $fmt = null): array
    {
        return ['type' => 'num', 'v' => $value, 's' => $style, 'fmt' => $fmt];
    }

    private function formula(string $formula, int|float|string $cached, int $style = 4, ?string $fmt = null): array
    {
        return ['type' => 'formula', 'f' => $formula, 'v' => $cached, 's' => $style, 'fmt' => $fmt];
    }

    private function buildXlsx(array $sheets): string
    {
        $files = [];
        $formatMap = [];
        $cellXfs = [
            // 0: default
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>',
            // 1: title
            '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>',
            // 2: subtitle
            '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>',
            // 3: navy header
            '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment wrapText="1" vertical="center"/></xf>',
            // 4: data cell
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>',
            // 5: blue highlight
            '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>',
            // 6: green highlight
            '<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>',
            // 7: section title
            '<xf numFmtId="0" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1"/>',
        ];
        $numFmts = [];
        $nextFmtId = 164;

        $resolveStyle = function (int $baseStyle, ?string $fmt) use (&$formatMap, &$cellXfs, &$numFmts, &$nextFmtId): int {
            if (!$fmt) {
                return $baseStyle;
            }
            $key = $baseStyle . '|' . $fmt;
            if (isset($formatMap[$key])) {
                return $formatMap[$key];
            }
            if (!isset($formatMap['fmt:' . $fmt])) {
                $fmtId = $nextFmtId++;
                $formatMap['fmt:' . $fmt] = $fmtId;
                $numFmts[] = '<numFmt numFmtId="' . $fmtId . '" formatCode="' . htmlspecialchars($fmt, ENT_XML1, 'UTF-8') . '"/>';
            }
            $fmtId = $formatMap['fmt:' . $fmt];

            $fontId = match ($baseStyle) {
                5, 6 => 4,
                default => 0,
            };
            $fillId = match ($baseStyle) {
                5 => 3,
                6 => 4,
                default => 0,
            };
            $applyFill = $fillId > 0 ? ' applyFill="1"' : '';
            $applyFont = $fontId > 0 ? ' applyFont="1"' : '';

            $xfIdx = count($cellXfs);
            $cellXfs[] = '<xf numFmtId="' . $fmtId . '" fontId="' . $fontId . '" fillId="' . $fillId . '" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"' . $applyFont . $applyFill . '/>';
            $formatMap[$key] = $xfIdx;
            return $xfIdx;
        };

        $sheetOverrides = '';
        $workbookSheets = '';
        $workbookRels = '';

        foreach ($sheets as $idx => $sheet) {
            $num = $idx + 1;
            $safeName = htmlspecialchars(mb_substr($sheet['name'], 0, 31), ENT_XML1, 'UTF-8');
            $sheetOverrides .= '<Override PartName="/xl/worksheets/sheet' . $num . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $workbookSheets .= '<sheet name="' . $safeName . '" sheetId="' . $num . '" r:id="rId' . $num . '"/>';
            $workbookRels .= '<Relationship Id="rId' . $num . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $num . '.xml"/>';
            $files['xl/worksheets/sheet' . $num . '.xml'] = $this->buildWorksheetXml($sheet['rows'], $resolveStyle);
        }

        $styleRelId = count($sheets) + 1;
        $workbookRels .= '<Relationship Id="rId' . $styleRelId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $files['[Content_Types].xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $sheetOverrides
            . '</Types>';

        $files['_rels/.rels'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $files['xl/workbook.xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $workbookSheets . '</sheets>'
            . '<calcPr fullCalcOnLoad="1"/>'
            . '</workbook>';

        $files['xl/_rels/workbook.xml.rels'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $workbookRels
            . '</Relationships>';

        $numFmtsXml = !empty($numFmts)
            ? '<numFmts count="' . count($numFmts) . '">' . implode('', $numFmts) . '</numFmts>'
            : '';

        $files['xl/styles.xml'] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $numFmtsXml
            . '<fonts count="5">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="13"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF475569"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F3864"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFD9E2F3"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE2EFDA"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border/>'
            . '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="' . count($cellXfs) . '">' . implode('', $cellXfs) . '</cellXfs>'
            . '</styleSheet>';

        return $this->createZip($files);
    }

    private function buildWorksheetXml(array $rows, callable $resolveStyle): string
    {
        $colWidths = [];
        ksort($rows);

        foreach ($rows as $rIdx => $row) {
            if ($rIdx <= 2) {
                continue; // don't stretch column A for title/subtitle
            }
            foreach ($row as $cIdx => $cell) {
                $text = (string) ($cell['v'] ?? '');
                $len = mb_strlen($text) + 4;
                $colWidths[$cIdx] = max($colWidths[$cIdx] ?? 12, min(38, $len));
            }
        }

        $colsXml = '';
        if (!empty($colWidths)) {
            $colsXml = '<cols>';
            foreach ($colWidths as $cIdx => $width) {
                $colNum = $cIdx + 1;
                $colsXml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';
        }

        $sheetData = '<sheetData>';
        foreach ($rows as $rowNum => $row) {
            $sheetData .= '<row r="' . $rowNum . '">';
            foreach ($row as $cIdx => $cell) {
                $cellRef = $this->colLetter($cIdx) . $rowNum;
                $styleId = $resolveStyle((int) ($cell['s'] ?? 4), $cell['fmt'] ?? null);
                $type = $cell['type'] ?? 'str';

                if ($type === 'formula') {
                    $f = htmlspecialchars($cell['f'], ENT_XML1, 'UTF-8');
                    $v = $cell['v'];
                    if (is_int($v) || is_float($v)) {
                        $sheetData .= '<c r="' . $cellRef . '" s="' . $styleId . '"><f>' . $f . '</f><v>' . $v . '</v></c>';
                    } else {
                        $escapedV = htmlspecialchars((string) $v, ENT_XML1, 'UTF-8');
                        $sheetData .= '<c r="' . $cellRef . '" t="str" s="' . $styleId . '"><f>' . $f . '</f><v>' . $escapedV . '</v></c>';
                    }
                } elseif ($type === 'num') {
                    $sheetData .= '<c r="' . $cellRef . '" s="' . $styleId . '"><v>' . $cell['v'] . '</v></c>';
                } else {
                    $escaped = htmlspecialchars((string) $cell['v'], ENT_XML1, 'UTF-8');
                    $sheetData .= '<c r="' . $cellRef . '" t="inlineStr" s="' . $styleId . '"><is><t>' . $escaped . '</t></is></c>';
                }
            }
            $sheetData .= '</row>';
        }
        $sheetData .= '</sheetData>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . $sheetData
            . '</worksheet>';
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        $index++;
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $index = (int) (($index - $mod) / 26);
        }
        return $letter;
    }

    private function createZip(array $files): string
    {
        $data = '';
        $centralDir = '';
        $offset = 0;

        foreach ($files as $name => $content) {
            $nameLen = strlen($name);
            $uncompressedLen = strlen($content);
            $crc = crc32($content);
            $compressed = gzdeflate($content);
            $compressedLen = strlen($compressed);

            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034b50,
                20,
                0,
                8,
                0,
                0,
                $crc,
                $compressedLen,
                $uncompressedLen,
                $nameLen,
                0
            );

            $data .= $localHeader . $name . $compressed;

            $centralHeader = pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50,
                20,
                20,
                0,
                8,
                0,
                0,
                $crc,
                $compressedLen,
                $uncompressedLen,
                $nameLen,
                0,
                0,
                0,
                0,
                0,
                $offset
            );

            $centralDir .= $centralHeader . $name;
            $offset = strlen($data);
        }

        $count = count($files);
        $endRecord = pack(
            'VvvvvVVv',
            0x06054b50,
            0,
            0,
            $count,
            $count,
            strlen($centralDir),
            strlen($data),
            0
        );

        return $data . $centralDir . $endRecord;
    }
}
