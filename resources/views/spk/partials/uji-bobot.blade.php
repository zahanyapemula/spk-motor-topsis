<section id="tab-uji-bobot" class="tab-panel {{ $isPrintMode ? 'no-print' : 'hidden' }} space-y-5">
    @php
        $preview = session('sensitivity_preview');
        $baseByKode = collect($calculation['ranking'] ?? [])->keyBy('kode');
    @endphp

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Form Simulasi Skenario Bobot --}}
        <div class="surface-card rounded-lg border border-gray-200 bg-white p-5">
            <h3 class="text-base font-bold text-gray-900">Simulasi Uji Perubahan Bobot</h3>
            <p class="mt-0.5 text-xs text-gray-500">Uji skenario bobot untuk melihat pergeseran nilai V dan peringkat tanpa mengubah bobot utama.</p>

            {{-- Quick Scenario Presets --}}
            <div class="mt-3">
                <p class="mb-1.5 text-[11px] font-semibold uppercase tracking-wide text-gray-500">Skenario Cepat</p>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="applyWeightPreset('Semua Sama', 'equal')"
                        class="surface-muted rounded border border-gray-300 bg-gray-50 px-2 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-100">
                        Semua Sama (1)
                    </button>
                    <button type="button" onclick="applyWeightPreset('Fokus Biaya', 'cost')"
                        class="surface-muted rounded border border-gray-300 bg-gray-50 px-2 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-100">
                        Fokus Cost (5 vs 1)
                    </button>
                    <button type="button" onclick="applyWeightPreset('Fokus Kenyamanan & Aman', 'comfort')"
                        class="surface-muted rounded border border-gray-300 bg-gray-50 px-2 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-100">
                        Fokus Skor 1–5
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('sensitivity.run') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Nama Skenario</label>
                    <input id="sim-nama-skenario" name="nama_skenario" placeholder="Contoh: Fokus Biaya" required class="field">
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-medium text-gray-700">Bobot Simulasi per Kriteria</label>
                    @foreach($criteria as $c)
                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate text-xs text-gray-700" title="{{ $c->nama }}">
                                <b>{{ $c->kode }}</b> ({{ strtoupper($c->atribut) }})
                            </span>
                            <input
                                type="text"
                                inputmode="decimal"
                                name="bobot_uji[{{ $c->id }}]"
                                data-sim-kode="{{ $c->kode }}"
                                data-sim-atribut="{{ $c->atribut }}"
                                data-sim-tipe="{{ $c->tipe_input }}"
                                value="{{ $c->bobot }}"
                                required
                                class="sim-weight-input w-24 rounded-md border border-gray-300 bg-white px-2.5 py-1 text-right text-xs text-gray-900 focus:border-blue-600 focus:outline-none"
                            >
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Jalankan Simulasi
                </button>
            </form>
        </div>

        {{-- Hasil Perbandingan Simulasi Terbaru & Riwayat --}}
        <div class="space-y-5 lg:col-span-2">
            @if($preview)
                <div class="surface-card rounded-lg border border-blue-200 bg-white p-5">
                    <div class="mb-3 flex items-center justify-between border-b border-gray-200 pb-2.5">
                        <div>
                            <h4 class="text-base font-bold text-gray-900">Hasil Simulasi: {{ $preview['nama_skenario'] }}</h4>
                            <p class="text-xs text-gray-500">Perbandingan peringkat bobot asli vs bobot simulasi.</p>
                        </div>
                        <span class="rounded bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-800">Simulasi Aktif</span>
                    </div>

                    <div class="overflow-x-auto rounded-md border border-gray-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                                <tr class="border-b border-gray-200">
                                    <th class="p-2.5">Alternatif</th>
                                    <th class="p-2.5">Rank Asli</th>
                                    <th class="p-2.5">V Asli</th>
                                    <th class="p-2.5">Rank Simulasi</th>
                                    <th class="p-2.5">V Simulasi</th>
                                    <th class="p-2.5">Selisih V</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($preview['ranking'] as $simRow)
                                    @php
                                        $orig = $baseByKode->get($simRow['kode']);
                                        $diff = $orig ? ($simRow['nilai_v'] - $orig['nilai_v']) : 0;
                                    @endphp
                                    <tr>
                                        <td class="p-2.5 font-semibold text-gray-900">{{ $simRow['kode'] }} — {{ $simRow['nama'] }}</td>
                                        <td class="p-2.5">{{ $orig['peringkat'] ?? '-' }}</td>
                                        <td class="p-2.5 font-mono text-gray-700">{{ isset($orig['nilai_v']) ? number_format($orig['nilai_v'], 4) : '-' }}</td>
                                        <td class="p-2.5 font-bold text-blue-600">#{{ $simRow['peringkat'] }}</td>
                                        <td class="p-2.5 font-mono font-bold text-blue-600">{{ number_format($simRow['nilai_v'], 4) }}</td>
                                        <td class="p-2.5 font-mono text-xs {{ $diff >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                            {{ $diff >= 0 ? '+' : '' }}{{ number_format($diff, 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- Riwayat Uji Bobot --}}
            <div class="surface-card rounded-lg border border-gray-200 bg-white p-5">
                <div class="mb-3 flex items-center justify-between border-b border-gray-200 pb-2.5">
                    <div>
                        <h4 class="text-base font-bold text-gray-900">Riwayat Skenario Uji Bobot</h4>
                        <p class="text-xs text-gray-500">Tersimpan di tabel riwayat tanpa memengaruhi bobot utama.</p>
                    </div>
                    <span class="surface-muted rounded border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                        {{ $weightTests->count() }} Skenario
                    </span>
                </div>

                @if($weightTests->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($weightTests as $test)
                            @php $winner = $test->hasil[0] ?? null; @endphp
                            <div class="surface-muted rounded-md border border-gray-200 bg-gray-50 p-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <span class="text-sm font-bold text-gray-900">{{ $test->nama_skenario }}</span>
                                        <span class="ml-2 text-xs text-gray-500">{{ \Carbon\Carbon::parse($test->created_at)->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('sensitivity.destroy', $test->id) }}" onsubmit="return confirm('Hapus riwayat skenario ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-red-200 bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-1.5 text-[11px] text-gray-600">
                                    @foreach($test->komposisi as $k)
                                        <span class="surface-card rounded border border-gray-200 bg-white px-2 py-0.5">
                                            {{ $k['kode'] }}: <b>{{ $k['bobot'] }}</b>
                                        </span>
                                    @endforeach
                                </div>
                                @if($winner)
                                    <p class="mt-2 text-xs text-gray-700">
                                        Peringkat 1: <b class="text-blue-600">{{ $winner['kode'] }} — {{ $winner['nama'] }}</b>
                                        (V = {{ number_format($winner['nilai_v'], 4) }})
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">
                        Belum ada riwayat uji bobot. Jalankan simulasi di sebelah kiri untuk melihat hasilnya.
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
