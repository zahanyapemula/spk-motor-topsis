<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Hasil;
use App\Models\Kriteria;
use App\Models\Nilai;
use App\Models\User;
use App\Services\TopsisExcelExportService;
use App\Services\TopsisService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(TopsisService $topsis)
    {
        $alternatives = Alternatif::orderBy('kode')->get();
        $criteria = Kriteria::orderBy('kode')->get();
        $matrix = $this->matrix($alternatives, $criteria);
        $calculation = $topsis->calculate($alternatives->toArray(), $criteria->toArray(), $matrix);
        $weightTests = DB::table('riwayat_uji_bobot')->orderByDesc('id')->limit(10)->get()->map(function ($item) {
            $item->komposisi = json_decode($item->komposisi_bobot_json, true) ?? [];
            $item->hasil = json_decode($item->hasil_ringkas_json, true) ?? [];
            return $item;
        });

        $mahasiswaUsers = auth()->user()?->role === 'admin'
            ? User::where('role', 'mahasiswa')
                ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END")
                ->orderByDesc('id')
                ->get()
            : collect();
        $pendingUsersCount = $mahasiswaUsers->where('status', 'pending')->count();

        return view('spk.dashboard', compact('alternatives', 'criteria', 'matrix', 'calculation', 'weightTests', 'mahasiswaUsers', 'pendingUsersCount'));
    }

    public function save(Request $request)
    {
        $rawNilai = $request->input('nilai', []);
        if (is_array($rawNilai)) {
            foreach ($rawNilai as $altId => $critValues) {
                if (!is_array($critValues)) continue;
                foreach ($critValues as $critId => $val) {
                    $rawNilai[$altId][$critId] = str_replace(',', '.', trim((string) $val));
                }
            }
            $request->merge(['nilai' => $rawNilai]);
        }

        $data = $request->validate([
            'nilai' => ['required', 'array'],
            'nilai.*.*' => ['required', 'numeric', 'min:0'],
        ]);

        $criteriaMap = Kriteria::all()->keyBy('id');
        foreach ($data['nilai'] as $alternativeId => $criteriaValues) {
            foreach ($criteriaValues as $criteriaId => $value) {
                $crit = $criteriaMap->get($criteriaId);
                if ($crit && $crit->tipe_input === 'skor_1_5') {
                    $num = (float) $value;
                    if ($num < 1 || $num > 5) {
                        return back()
                            ->withInput()
                            ->withErrors(['nilai' => "Nilai untuk kriteria {$crit->kode} ({$crit->nama}) harus berada pada rentang 1 sampai 5."]);
                    }
                }
            }
        }

        foreach ($data['nilai'] as $alternativeId => $criteriaValues) {
            foreach ($criteriaValues as $criteriaId => $value) {
                Nilai::updateOrCreate(
                    ['alternatif_id' => $alternativeId, 'kriteria_id' => $criteriaId],
                    ['nilai' => $value]
                );
            }
        }

        return back()->with('success', 'Matriks nilai berhasil disimpan.');
    }

    public function recalculate(TopsisService $topsis)
    {
        $alternatives = Alternatif::orderBy('kode')->get();
        $criteria = Kriteria::orderBy('kode')->get();
        $matrix = $this->matrix($alternatives, $criteria);
        $calculation = $topsis->calculate($alternatives->toArray(), $criteria->toArray(), $matrix);

        DB::transaction(function () use ($calculation) {
            Hasil::where('sesi_id', 'aktif')->delete();
            foreach ($calculation['ranking'] as $row) {
                Hasil::create([
                    'sesi_id' => 'aktif',
                    'alternatif_id' => $row['alternatif_id'],
                    'd_plus' => $row['d_plus'],
                    'd_minus' => $row['d_minus'],
                    'nilai_v' => $row['nilai_v'],
                    'peringkat' => $row['peringkat'],
                ]);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Perhitungan TOPSIS berhasil diperbarui.');
    }

    public function exportPdf(TopsisService $topsis)
    {
        $alternatives = Alternatif::orderBy('kode')->get();
        $criteria = Kriteria::orderBy('kode')->get();
        $matrix = $this->matrix($alternatives, $criteria);
        $calculation = $topsis->calculate($alternatives->toArray(), $criteria->toArray(), $matrix);

        $pdf = Pdf::loadView('spk.report-pdf', compact('alternatives', 'criteria', 'matrix', 'calculation'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-spk-topsis-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(TopsisService $topsis, TopsisExcelExportService $excel)
    {
        $alternatives = Alternatif::orderBy('kode')->get();
        $criteria = Kriteria::orderBy('kode')->get();
        $matrix = $this->matrix($alternatives, $criteria);
        $calculation = $topsis->calculate($alternatives->toArray(), $criteria->toArray(), $matrix);
        $weightTests = DB::table('riwayat_uji_bobot')->orderByDesc('id')->limit(10)->get();

        $binary = $excel->generate($alternatives, $criteria, $matrix, $calculation, $weightTests);
        $filename = 'perhitungan-spk-topsis-' . now()->format('Ymd-His') . '.xlsx';

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($binary),
        ]);
    }

    public function exportCsv(TopsisService $topsis)
    {
        $alternatives = Alternatif::orderBy('kode')->get();
        $criteria = Kriteria::orderBy('kode')->get();
        $matrix = $this->matrix($alternatives, $criteria);
        $calculation = $topsis->calculate($alternatives->toArray(), $criteria->toArray(), $matrix);

        $filename = 'laporan-spk-topsis-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($alternatives, $criteria, $matrix, $calculation) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['HASIL RANKING TOPSIS']);
            fputcsv($out, ['Peringkat', 'Kode', 'Nama Motor', 'Varian', 'D+', 'D-', 'Nilai V']);
            foreach ($calculation['ranking'] as $row) {
                fputcsv($out, [
                    $row['peringkat'],
                    $row['kode'],
                    $row['nama'],
                    $row['varian'],
                    number_format($row['d_plus'], 6, '.', ''),
                    number_format($row['d_minus'], 6, '.', ''),
                    number_format($row['nilai_v'], 6, '.', ''),
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['KRITERIA & BOBOT']);
            fputcsv($out, ['Kode', 'Nama Kriteria', 'Atribut', 'Tipe Input', 'Bobot', 'Bobot Desimal']);
            foreach ($criteria as $c) {
                fputcsv($out, [$c->kode, $c->nama, strtoupper($c->atribut), $c->tipe_input, $c->bobot, $c->bobot_desimal]);
            }

            fputcsv($out, []);
            fputcsv($out, ['MATRIKS KEPUTUSAN (X)']);
            $header = array_merge(['Kode', 'Alternatif'], $criteria->pluck('kode')->toArray());
            fputcsv($out, $header);
            foreach ($alternatives as $a) {
                $line = [$a->kode, $a->nama];
                foreach ($criteria as $c) {
                    $line[] = $matrix[$a->id][$c->id] ?? 0;
                }
                fputcsv($out, $line);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function runSensitivity(Request $request, TopsisService $topsis)
    {
        $rawBobot = $request->input('bobot_uji', []);
        if (is_array($rawBobot)) {
            foreach ($rawBobot as $cid => $val) {
                $rawBobot[$cid] = str_replace(',', '.', trim((string) $val));
            }
            $request->merge(['bobot_uji' => $rawBobot]);
        }

        $data = $request->validate([
            'nama_skenario' => ['required', 'string', 'max:100'],
            'bobot_uji' => ['required', 'array'],
            'bobot_uji.*' => ['required', 'numeric', 'min:0.0001'],
        ]);

        $alternatives = Alternatif::orderBy('kode')->get();
        $criteria = Kriteria::orderBy('kode')->get();
        $matrix = $this->matrix($alternatives, $criteria);

        $totalUji = 0.0;
        foreach ($criteria as $c) {
            $totalUji += (float) ($data['bobot_uji'][$c->id] ?? $c->bobot);
        }

        $simCriteria = [];
        $komposisi = [];
        foreach ($criteria as $c) {
            $b = (float) ($data['bobot_uji'][$c->id] ?? $c->bobot);
            $dec = $totalUji > 0 ? round($b / $totalUji, 4) : 0;
            $row = $c->toArray();
            $row['bobot'] = $b;
            $row['bobot_desimal'] = $dec;
            $simCriteria[] = $row;
            $komposisi[] = [
                'kode' => $c->kode,
                'bobot' => $b,
                'bobot_desimal' => $dec,
            ];
        }

        $simCalc = $topsis->calculate($alternatives->toArray(), $simCriteria, $matrix);

        DB::table('riwayat_uji_bobot')->insert([
            'nama_skenario' => $data['nama_skenario'],
            'komposisi_bobot_json' => json_encode($komposisi),
            'hasil_ringkas_json' => json_encode($simCalc['ranking']),
            'created_at' => now(),
        ]);

        return back()
            ->with('success', 'Simulasi skenario "' . $data['nama_skenario'] . '" berhasil dijalankan tanpa mengubah bobot utama.')
            ->with('sensitivity_preview', [
                'nama_skenario' => $data['nama_skenario'],
                'komposisi' => $komposisi,
                'ranking' => $simCalc['ranking'],
            ]);
    }

    public function destroySensitivity(int $id)
    {
        DB::table('riwayat_uji_bobot')->where('id', $id)->delete();
        return back()->with('success', 'Riwayat uji bobot berhasil dihapus.');
    }

    private function matrix($alternatives, $criteria): array
    {
        $matrix = [];
        foreach ($alternatives as $alternative) {
            foreach ($criteria as $criterion) {
                $matrix[$alternative->id][$criterion->id] = (float) (Nilai::where('alternatif_id', $alternative->id)->where('kriteria_id', $criterion->id)->value('nilai') ?? 0);
            }
        }
        return $matrix;
    }
}
