<section id="tab-matriks" class="tab-panel {{ $isPrintMode ? '' : 'hidden' }} space-y-5">
    <div class="print-section surface-card rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-col gap-3 border-b border-gray-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Matriks Nilai Alternatif (X)</h3>
                <p class="mt-0.5 text-xs text-gray-500">Isi angka aktual. Kriteria bertipe skor 1–5 menggunakan rentang 1 sampai 5.</p>
            </div>
            <div class="no-print flex flex-wrap gap-2">
                <button type="submit" form="matrix-form" class="inline-flex items-center gap-1.5 rounded-md bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                    Simpan Matriks
                </button>
                <form method="POST" action="{{ route('topsis.calculate') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-md bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                        Hitung TOPSIS
                    </button>
                </form>
            </div>
        </div>

        <form id="matrix-form" method="POST" action="{{ route('nilai.save') }}">
            @csrf
            <div class="overflow-x-auto rounded-md border border-gray-200">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr class="border-b border-gray-200">
                            <th class="sticky-head sticky left-0 z-10 bg-gray-50 p-3 font-semibold">Alternatif</th>
                            @foreach($criteria as $c)
                                <th class="p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-gray-900">{{ $c->kode }}</span>
                                        <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold {{ $c->atribut === 'benefit' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ strtoupper($c->atribut) }}
                                        </span>
                                    </div>
                                    <div class="mt-0.5 max-w-[140px] truncate text-[11px] font-normal normal-case text-gray-500" title="{{ $c->nama }}">
                                        {{ $c->nama }}
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($alternatives as $a)
                            <tr class="hover:bg-gray-50">
                                <td class="sticky-col sticky left-0 z-10 bg-white p-3 font-semibold text-gray-900">
                                    <div>{{ $a->kode }} — {{ $a->nama }}</div>
                                    @if($a->varian)
                                        <div class="text-xs font-normal text-gray-500">{{ $a->varian }}</div>
                                    @endif
                                </td>
                                @foreach($criteria as $c)
                                    <td class="p-2.5">
                                        <input
                                            name="nilai[{{ $a->id }}][{{ $c->id }}]"
                                            type="number"
                                            step="any"
                                            min="{{ $c->tipe_input === 'skor_1_5' ? 1 : 0 }}"
                                            @if($c->tipe_input === 'skor_1_5') max="5" @endif
                                            value="{{ $matrix[$a->id][$c->id] ?? '' }}"
                                            required
                                            class="w-32 rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-sm text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/15"
                                        >
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $criteria->count() + 1 }}" class="p-6 text-center text-gray-500">
                                    Belum ada data alternatif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</section>
