<section id="tab-ringkasan" class="tab-panel space-y-5">
    {{-- Visual Ranking Bar & Kesimpulan --}}
    <div class="grid gap-5 lg:grid-cols-3">
        <div class="print-section surface-card rounded-lg border border-gray-200 bg-white p-5 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-3">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Grafik Preferensi (Nilai V)</h3>
                    <p class="text-xs text-gray-500">Nilai mendekati 1.0000 menjadi rekomendasi tertinggi.</p>
                </div>
                <button type="button" onclick="switchTab('hasil')" class="no-print text-xs font-semibold text-blue-600 hover:underline">
                    Lihat Detail &rarr;
                </button>
            </div>

            @if(!empty($calculation['ranking']))
                <div class="space-y-3.5">
                    @foreach($calculation['ranking'] as $row)
                        @php
                            $pct = max(4, min(100, round($row['nilai_v'] * 100, 1)));
                            $isFirst = $row['peringkat'] === 1;
                        @endphp
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-5 w-5 items-center justify-center rounded text-xs font-bold {{ $isFirst ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $row['peringkat'] }}
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ $row['kode'] }} — {{ $row['nama'] }}</span>
                                    @if(!empty($row['varian']))
                                        <span class="text-xs text-gray-500">({{ $row['varian'] }})</span>
                                    @endif
                                </div>
                                <span class="font-mono text-sm font-semibold {{ $isFirst ? 'text-blue-600' : 'text-gray-700' }}">
                                    {{ number_format($row['nilai_v'], 4) }}
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded bg-gray-100">
                                <div class="progress-bar h-full rounded {{ $isFirst ? 'bg-blue-600' : 'bg-gray-400' }}"
                                    data-width="{{ $pct }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">
                    Belum ada data perhitungan. Tambahkan alternatif dan kriteria terlebih dahulu.
                </div>
            @endif
        </div>

        <div class="print-section surface-card rounded-lg border border-gray-200 bg-white p-5">
            <div class="mb-3 border-b border-gray-200 pb-3">
                <h3 class="text-base font-bold text-gray-900">Kesimpulan &amp; Rekomendasi</h3>
                <p class="mt-0.5 text-xs text-gray-500">Interpretasi peringkat alternatif berdasarkan nilai preferensi (V).</p>
            </div>

            @if(!empty($calculation['ranking']))
                @php
                    $rankingList = $calculation['ranking'];
                    $totalRank = count($rankingList);
                    $bestAlt = $rankingList[0];
                    $worstAlt = $totalRank > 1 ? $rankingList[$totalRank - 1] : null;
                    $middleAlts = $totalRank > 2 ? array_slice($rankingList, 1, $totalRank - 2) : [];
                @endphp

                <div class="space-y-3 text-sm leading-relaxed text-gray-700">
                    <div class="rounded-md border border-blue-200 bg-blue-50 p-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Paling Direkomendasikan (Peringkat #1)</p>
                        <p class="mt-1 text-xs text-gray-700">
                            <b class="text-gray-900">{{ $bestAlt['kode'] }} — {{ $bestAlt['nama'] }}{{ !empty($bestAlt['varian']) ? ' (' . $bestAlt['varian'] . ')' : '' }}</b>
                            merupakan alternatif yang paling direkomendasikan dengan nilai preferensi tertinggi
                            <b class="font-mono text-blue-600">V = {{ number_format($bestAlt['nilai_v'], 4) }}</b>
                            (D+ = {{ number_format($bestAlt['d_plus'], 4) }}, D- = {{ number_format($bestAlt['d_minus'], 4) }}).
                        </p>
                    </div>

                    @if(!empty($middleAlts))
                        <div class="surface-muted rounded-md border border-gray-200 bg-gray-50 p-3">
                            <p class="text-xs font-semibold text-gray-800">Alternatif Lainnya</p>
                            <p class="mt-1 text-xs text-gray-600">
                                Sebagai pilihan berikutnya,
                                @foreach($middleAlts as $idx => $mid)
                                    <b>{{ $mid['kode'] }} — {{ $mid['nama'] }}</b> berada di peringkat #{{ $mid['peringkat'] }} (V = {{ number_format($mid['nilai_v'], 4) }}){{ $idx < count($middleAlts) - 1 ? ', sedangkan ' : '.' }}
                                @endforeach
                            </p>
                        </div>
                    @endif

                    @if($worstAlt)
                        <div class="rounded-md border border-amber-200 bg-amber-50 p-3">
                            <p class="text-xs font-semibold text-amber-800">Peringkat Terbawah (Peringkat #{{ $worstAlt['peringkat'] }})</p>
                            <p class="mt-1 text-xs text-gray-700">
                                <b>{{ $worstAlt['kode'] }} — {{ $worstAlt['nama'] }}{{ !empty($worstAlt['varian']) ? ' (' . $worstAlt['varian'] . ')' : '' }}</b>
                                menempati posisi paling bawah dengan nilai preferensi terendah
                                <b class="font-mono">V = {{ number_format($worstAlt['nilai_v'], 4) }}</b>
                                (D+ = {{ number_format($worstAlt['d_plus'], 4) }}, D- = {{ number_format($worstAlt['d_minus'], 4) }}),
                                sehingga menjadi opsi yang paling kurang direkomendasikan pada komposisi bobot saat ini.
                            </p>
                        </div>
                    @endif
                </div>
            @else
                <div class="rounded border border-dashed border-gray-300 p-5 text-center text-xs text-gray-500">
                    Belum ada data peringkat untuk disimpulkan.
                </div>
            @endif
        </div>
    </div>
</section>
