<section id="tab-hasil" class="tab-panel {{ $isPrintMode ? '' : 'hidden' }} space-y-5">
    {{-- Ranking Table --}}
    <div class="print-section surface-card rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-col gap-2 border-b border-gray-200 pb-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Hasil Ranking TOPSIS</h3>
                <p class="text-xs text-gray-500">Nilai preferensi (V) terbesar menjadi rekomendasi utama.</p>
            </div>
            <span class="surface-muted inline-flex w-fit items-center rounded border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                Cost &amp; Benefit
            </span>
        </div>

        <div class="overflow-x-auto rounded-md border border-gray-200">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                    <tr class="border-b border-gray-200">
                        <th class="p-3">Peringkat</th>
                        <th class="p-3">Alternatif</th>
                        <th class="p-3">Jarak Ideal Positif (D+)</th>
                        <th class="p-3">Jarak Ideal Negatif (D-)</th>
                        <th class="p-3">Nilai Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($calculation['ranking'] as $row)
                        @php
                            $isFirst = $row['peringkat'] === 1;
                            $pct = max(4, min(100, round($row['nilai_v'] * 100, 1)));
                        @endphp
                        <tr class="{{ $isFirst ? 'bg-blue-50' : 'hover:bg-gray-50' }}">
                            <td class="p-3">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded text-xs font-bold {{ $isFirst ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $row['peringkat'] }}
                                </span>
                            </td>
                            <td class="p-3">
                                <div class="font-semibold text-gray-900">{{ $row['kode'] }} — {{ $row['nama'] }}</div>
                                @if(!empty($row['varian']))
                                    <div class="text-xs text-gray-500">{{ $row['varian'] }}</div>
                                @endif
                            </td>
                            <td class="p-3 font-mono text-gray-700">{{ number_format($row['d_plus'], 4) }}</td>
                            <td class="p-3 font-mono text-gray-700">{{ number_format($row['d_minus'], 4) }}</td>
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-sm font-bold {{ $isFirst ? 'text-blue-600' : 'text-gray-900' }}">
                                        {{ number_format($row['nilai_v'], 4) }}
                                    </span>
                                    <div class="h-2 w-24 overflow-hidden rounded bg-gray-200">
                                        <div class="progress-bar h-full rounded {{ $isFirst ? 'bg-blue-600' : 'bg-gray-500' }}" data-width="{{ $pct }}"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">Belum ada hasil perhitungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Step-by-Step TOPSIS Details --}}
    @if(!empty($calculation['matrix_r']) && !empty($calculation['matrix_y']))
        <div class="grid gap-5 lg:grid-cols-2">
            {{-- Matriks Ternormalisasi R --}}
            <div class="print-section surface-card rounded-lg border border-gray-200 bg-white p-5">
                <h4 class="text-sm font-bold text-gray-900">Matriks Ternormalisasi (R)</h4>
                <p class="mb-3 text-xs text-gray-500">Hasil normalisasi Euclidean dari matriks nilai X.</p>
                <div class="overflow-x-auto rounded-md border border-gray-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr class="border-b border-gray-200">
                                <th class="p-2.5">Alt</th>
                                @foreach($criteria as $c)
                                    <th class="p-2.5">{{ $c->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 font-mono">
                            @foreach($alternatives as $a)
                                <tr>
                                    <td class="p-2.5 font-sans font-semibold text-gray-900">{{ $a->kode }}</td>
                                    @foreach($criteria as $c)
                                        <td class="p-2.5 text-gray-700">{{ number_format($calculation['matrix_r'][$a->id][$c->id] ?? 0, 4) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Matriks Terbobot Y --}}
            <div class="print-section surface-card rounded-lg border border-gray-200 bg-white p-5">
                <h4 class="text-sm font-bold text-gray-900">Matriks Terbobot (Y)</h4>
                <p class="mb-3 text-xs text-gray-500">Perkalian matriks R dengan bobot (W) masing-masing kriteria.</p>
                <div class="overflow-x-auto rounded-md border border-gray-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr class="border-b border-gray-200">
                                <th class="p-2.5">Alt</th>
                                @foreach($criteria as $c)
                                    <th class="p-2.5">{{ $c->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 font-mono">
                            @foreach($alternatives as $a)
                                <tr>
                                    <td class="p-2.5 font-sans font-semibold text-gray-900">{{ $a->kode }}</td>
                                    @foreach($criteria as $c)
                                        <td class="p-2.5 text-gray-700">{{ number_format($calculation['matrix_y'][$a->id][$c->id] ?? 0, 4) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Solusi Ideal A+ dan A- --}}
        <div class="print-section surface-card rounded-lg border border-gray-200 bg-white p-5">
            <h4 class="text-sm font-bold text-gray-900">Solusi Ideal Positif (A+) &amp; Negatif (A-)</h4>
            <p class="mb-3 text-xs text-gray-500">Nilai acuan terbaik (A+) dan terburuk (A-) berdasarkan atribut Benefit/Cost.</p>
            <div class="overflow-x-auto rounded-md border border-gray-200">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr class="border-b border-gray-200">
                            <th class="p-2.5">Solusi Ideal</th>
                            @foreach($criteria as $c)
                                <th class="p-2.5">{{ $c->kode }} <span class="text-[10px] text-gray-500">({{ $c->atribut }})</span></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 font-mono">
                        <tr>
                            <td class="p-2.5 font-sans font-semibold text-emerald-700">A+ (Positif)</td>
                            @foreach($criteria as $c)
                                <td class="p-2.5 text-gray-800">{{ number_format($calculation['ideal_positive'][$c->id] ?? 0, 4) }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="p-2.5 font-sans font-semibold text-red-700">A- (Negatif)</td>
                            @foreach($criteria as $c)
                                <td class="p-2.5 text-gray-800">{{ number_format($calculation['ideal_negative'][$c->id] ?? 0, 4) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</section>
