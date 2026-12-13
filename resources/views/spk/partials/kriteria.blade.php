<section id="tab-kriteria" class="tab-panel {{ $isPrintMode ? 'no-print' : 'hidden' }} space-y-5">
    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Daftar Kriteria --}}
        <div class="surface-card rounded-lg border border-gray-200 bg-white p-5 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Daftar Kriteria &amp; Bobot</h3>
                    <p class="text-xs text-gray-500">Bobot desimal otomatis dinormalisasi setiap kali ada perubahan.</p>
                </div>
                <span class="surface-muted rounded border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                    Total Bobot: {{ number_format($totalBobot, 2) }}
                </span>
            </div>

            <div class="overflow-x-auto rounded-md border border-gray-200">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr class="border-b border-gray-200">
                            <th class="p-3">Kode</th>
                            <th class="p-3">Nama Kriteria</th>
                            <th class="p-3">Atribut</th>
                            <th class="p-3">Tipe</th>
                            <th class="p-3">Bobot</th>
                            <th class="p-3">Desimal</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($criteria as $c)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 font-semibold text-gray-900">{{ $c->kode }}</td>
                                <td class="p-3 text-gray-800">{{ $c->nama }}</td>
                                <td class="p-3">
                                    <span class="rounded px-2 py-0.5 text-xs font-semibold {{ $c->atribut === 'benefit' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ strtoupper($c->atribut) }}
                                    </span>
                                </td>
                                <td class="p-3 text-xs text-gray-600">
                                    {{ $c->tipe_input === 'skor_1_5' ? 'Skor 1–5' : 'Angka' }}
                                </td>
                                <td class="p-3 font-mono text-gray-800">{{ number_format($c->bobot, 2) }}</td>
                                <td class="p-3 font-mono font-semibold text-blue-600">{{ number_format($c->bobot_desimal, 4) }}</td>
                                <td class="p-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                            data-item="{{ json_encode([
                                                'url' => route('criteria.update', $c),
                                                'kode' => $c->kode,
                                                'nama' => $c->nama,
                                                'atribut' => $c->atribut,
                                                'tipe_input' => $c->tipe_input,
                                                'bobot' => $c->bobot,
                                            ]) }}"
                                            onclick="openEditCriteria(this)"
                                            class="surface-muted rounded border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('criteria.destroy', $c) }}" onsubmit="return confirm('Hapus kriteria {{ $c->kode }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500">Belum ada kriteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Form Tambah Kriteria --}}
        <div class="surface-card rounded-lg border border-gray-200 bg-white p-5">
            <h3 class="text-base font-bold text-gray-900">Tambah Kriteria Baru</h3>
            <p class="mt-0.5 text-xs text-gray-500">Tambahkan parameter penilaian baru.</p>

            <form method="POST" action="{{ route('criteria.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Kode Kriteria</label>
                    <input name="kode" placeholder="Contoh: C7" required class="field">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Nama Kriteria</label>
                    <input name="nama" placeholder="Contoh: Kapasitas Bagasi (L)" required class="field">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-700">Atribut</label>
                        <select name="atribut" class="field">
                            <option value="cost">Cost</option>
                            <option value="benefit">Benefit</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-700">Tipe Input</label>
                        <select name="tipe_input" class="field">
                            <option value="angka">Angka</option>
                            <option value="skor_1_5">Skor 1–5</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Bobot</label>
                    <input name="bobot" type="text" inputmode="decimal" placeholder="Contoh: 1–5, 3.7, 3,7, atau 0.0001" required class="field">
                    <p class="mt-1 text-[11px] text-gray-500">Mendukung angka bulat (1–5) maupun desimal (titik/koma, min 0.0001).</p>
                </div>
                <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Tambah Kriteria
                </button>
            </form>
        </div>
    </div>
</section>
