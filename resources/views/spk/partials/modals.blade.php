{{-- MODAL EDIT KRITERIA --}}
<div id="modal-edit-criteria" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="surface-card w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-lg">
        <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-2.5">
            <h3 class="text-base font-bold text-gray-900">Edit Kriteria</h3>
            <button type="button" onclick="closeModal('modal-edit-criteria')" class="text-lg text-gray-400 hover:text-gray-700">&times;</button>
        </div>
        <form id="form-edit-criteria" method="POST" action="" class="space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-700">Kode</label>
                <input id="edit-c-kode" name="kode" required class="field">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-700">Nama Kriteria</label>
                <input id="edit-c-nama" name="nama" required class="field">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Atribut</label>
                    <select id="edit-c-atribut" name="atribut" class="field">
                        <option value="cost">Cost</option>
                        <option value="benefit">Benefit</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-700">Tipe Input</label>
                    <select id="edit-c-tipe" name="tipe_input" class="field">
                        <option value="angka">Angka</option>
                        <option value="skor_1_5">Skor 1–5</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-700">Bobot</label>
                <input id="edit-c-bobot" name="bobot" type="text" inputmode="decimal" placeholder="Contoh: 1–5, 3.7, atau 0.0001" required class="field">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-edit-criteria')" class="surface-muted rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-md bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT ALTERNATIF --}}
<div id="modal-edit-alternative" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="surface-card w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-lg">
        <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-2.5">
            <h3 class="text-base font-bold text-gray-900">Edit Alternatif Motor</h3>
            <button type="button" onclick="closeModal('modal-edit-alternative')" class="text-lg text-gray-400 hover:text-gray-700">&times;</button>
        </div>
        <form id="form-edit-alternative" method="POST" action="" class="space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-700">Kode</label>
                <input id="edit-a-kode" name="kode" required class="field">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-700">Nama Motor</label>
                <input id="edit-a-nama" name="nama" required class="field">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-700">Varian</label>
                <input id="edit-a-varian" name="varian" class="field">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-700">Keterangan</label>
                <input id="edit-a-keterangan" name="keterangan" class="field">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-edit-alternative')" class="surface-muted rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-md bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
