<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil SPK Pemilihan Motor — Metode TOPSIS</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10.5px;
            color: #0f172a;
            margin: 18px 22px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #0e7490;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header .sub {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #0e7490;
            font-weight: bold;
        }
        .header h1 {
            margin: 3px 0 4px 0;
            font-size: 17px;
            color: #0f172a;
        }
        .header .meta {
            font-size: 9.5px;
            color: #475569;
        }
        h2 {
            font-size: 12px;
            color: #0e7490;
            margin: 14px 0 6px 0;
            border-left: 3px solid #0e7490;
            padding-left: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #0e7490;
            color: #ffffff;
            font-weight: bold;
            font-size: 9.5px;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .num {
            text-align: right;
            font-family: DejaVu Sans Mono, monospace;
        }
        .center {
            text-align: center;
        }
        .rank-1 td {
            background-color: #ecfeff !important;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 8.5px;
            font-weight: bold;
        }
        .badge-benefit {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-cost {
            background: #fef3c7;
            color: #92400e;
        }
        .summary-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 12px;
        }
        .page-break {
            page-break-before: always;
        }
        .footer {
            margin-top: 16px;
            font-size: 8.5px;
            color: #64748b;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
        }
    </style>
</head>
<body>
    @php $top = $calculation['ranking'][0] ?? null; @endphp

    <div class="header">
        <div class="sub">Sistem Pendukung Keputusan</div>
        <h1>Laporan Pemilihan Sepeda Motor — Metode TOPSIS</h1>
        <div class="meta">Dicetak pada: {{ now()->format('d/m/Y H:i') }} | Alternatif: {{ $alternatives->count() }} | Kriteria: {{ $criteria->count() }}</div>
    </div>

    @if($top)
        <div class="summary-box">
            <strong>Rekomendasi Utama (Peringkat #1):</strong>
            {{ $top['kode'] }} — {{ $top['nama'] }} {{ $top['varian'] }}
            (D+ = {{ number_format($top['d_plus'], 4) }}, D- = {{ number_format($top['d_minus'], 4) }}, <strong>Nilai V = {{ number_format($top['nilai_v'], 4) }}</strong>)
        </div>
    @endif

    <h2>1. Hasil Akhir &amp; Peringkat TOPSIS</h2>
    <table>
        <thead>
            <tr>
                <th class="center">Rank</th>
                <th>Kode</th>
                <th>Alternatif Motor</th>
                <th>Varian</th>
                <th class="num">D+</th>
                <th class="num">D-</th>
                <th class="num">Nilai V</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calculation['ranking'] as $row)
                <tr class="{{ $row['peringkat'] === 1 ? 'rank-1' : '' }}">
                    <td class="center">{{ $row['peringkat'] }}</td>
                    <td>{{ $row['kode'] }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['varian'] }}</td>
                    <td class="num">{{ number_format($row['d_plus'], 4) }}</td>
                    <td class="num">{{ number_format($row['d_minus'], 4) }}</td>
                    <td class="num">{{ number_format($row['nilai_v'], 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>2. Kriteria &amp; Bobot</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Kriteria</th>
                <th class="center">Atribut</th>
                <th>Tipe Input</th>
                <th class="num">Bobot</th>
                <th class="num">Bobot Desimal (w)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($criteria as $c)
                <tr>
                    <td>{{ $c->kode }}</td>
                    <td>{{ $c->nama }}</td>
                    <td class="center">
                        <span class="badge {{ $c->atribut === 'benefit' ? 'badge-benefit' : 'badge-cost' }}">
                            {{ strtoupper($c->atribut) }}
                        </span>
                    </td>
                    <td>{{ $c->tipe_input === 'skor_1_5' ? 'Skor 1-5' : 'Angka' }}</td>
                    <td class="num">{{ number_format($c->bobot, 2) }}</td>
                    <td class="num">{{ number_format($c->bobot_desimal, 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>3. Matriks Keputusan (X)</h2>
    <table>
        <thead>
            <tr>
                <th>Alternatif</th>
                @foreach($criteria as $c)
                    <th class="num">{{ $c->kode }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($alternatives as $a)
                <tr>
                    <td>{{ $a->kode }} — {{ $a->nama }}</td>
                    @foreach($criteria as $c)
                        <td class="num">{{ number_format($matrix[$a->id][$c->id] ?? 0, 2) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(!empty($calculation['matrix_r']) && !empty($calculation['matrix_y']))
        <div class="page-break"></div>

        <h2>4. Matriks Ternormalisasi (R)</h2>
        <table>
            <thead>
                <tr>
                    <th>Alternatif</th>
                    @foreach($criteria as $c)
                        <th class="num">{{ $c->kode }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($alternatives as $a)
                    <tr>
                        <td>{{ $a->kode }} — {{ $a->nama }}</td>
                        @foreach($criteria as $c)
                            <td class="num">{{ number_format($calculation['matrix_r'][$a->id][$c->id] ?? 0, 4) }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h2>5. Matriks Ternormalisasi Terbobot (Y)</h2>
        <table>
            <thead>
                <tr>
                    <th>Alternatif</th>
                    @foreach($criteria as $c)
                        <th class="num">{{ $c->kode }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($alternatives as $a)
                    <tr>
                        <td>{{ $a->kode }} — {{ $a->nama }}</td>
                        @foreach($criteria as $c)
                            <td class="num">{{ number_format($calculation['matrix_y'][$a->id][$c->id] ?? 0, 4) }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h2>6. Solusi Ideal Positif (A+) &amp; Negatif (A-)</h2>
        <table>
            <thead>
                <tr>
                    <th>Solusi Ideal</th>
                    @foreach($criteria as $c)
                        <th class="num">{{ $c->kode }} ({{ strtoupper($c->atribut) }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>A+ (Positif)</td>
                    @foreach($criteria as $c)
                        <td class="num">{{ number_format($calculation['ideal_positive'][$c->id] ?? 0, 4) }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>A- (Negatif)</td>
                    @foreach($criteria as $c)
                        <td class="num">{{ number_format($calculation['ideal_negative'][$c->id] ?? 0, 4) }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    @endif

    <div class="footer">
        Sistem Pendukung Keputusan Pemilihan Sepeda Motor — Metode TOPSIS
    </div>
</body>
</html>
