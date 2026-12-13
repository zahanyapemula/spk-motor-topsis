<section id="tab-alternatif" class="tab-panel {{ $isPrintMode ? 'no-print' : 'hidden' }} space-y-5">
    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Daftar Alternatif --}}
        <div class="surface-card rounded-lg border border-gray-200 bg-white p-5 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Daftar Alternatif Motor</h3>
                    <p class="text-xs text-gray-500">Kandidat sepeda motor yang akan dievaluasi.</p>
                </div>
                <span class="surface-muted rounded border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                    {{ $alternatives->count() }} Unit
                </span>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                @forelse($alternatives as $a)
                    <div class="surface-muted flex flex-col justify-between rounded-md border border-gray-200 bg-gray-50 p-4">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="rounded bg-blue-100 px-2 py-0.5 text-xs font-bold text-blue-800">{{ $a->kode }}</span>
                                @if($a->varian)
                                    <span class="rounded bg-gray-200 px-2 py-0.5 text-[11px] text-gray-700">{{ $a->varian }}</span>
                                @endif
                            </div>
                            <h4 class="mt-2 text-sm font-bold text-gray-900">{{ $a->nama }}</h4>
                            <p class="mt-1 text-xs text-gray-600">{{ $a->keterangan ?: 'Tidak ada keterangan tambahan.' }}</p>
                        </div>
                        <div class="mt-3 flex items-center justify-end gap-2 border-t border-gray-200 pt-2.5">
                            <button type="button"
                                data-item="{{ json_encode([
                                    'url' => route('alternative.update', $a),
                                    'kode' => $a->kode,
                                    'nama' => $a->nama,
                                    'varian' => $a->varian,
                                    'keterangan' => $a->keterangan,
                                ]) }}"
                                onclick="openEditAlternative(this)"
                                class="surface-card rounded border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('alternative.destroy', $a) }}" onsubmit="return confirm('Hapus alternatif {{ $a->kode }} — {{ $a->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 rounded border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">
                        Belum ada alternatif motor.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Form Tambah Alternatif --}}
        <div class="surface-card rounded-lg border border-gray-200 bg-white p-5">
            <h3 class="text-base font-bold text-gray-900">Tambah Alternatif Baru</h3>
            <p class="mt-0.5 text-xs text-gray-500">Tambahkan unit motor ke dalam perbandingan.</p>

            <form method="POST" action="{{ route('alternative.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Kode Alternatif</label>
                    <input name="kode" placeholder="Contoh: A5" required class="field">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Nama Motor</label>
                    <input name="nama" placeholder="Contoh: Yamaha NMAX 155" required class="field">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Varian</label>
                    <input name="varian" placeholder="Contoh: Connected / ABS" class="field">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Keterangan</label>
                    <input name="keterangan" placeholder="Catatan singkat (opsional)" class="field">
                </div>
                <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Tambah Alternatif
                </button>
            </form>
        </div>
    </div>
</section>
