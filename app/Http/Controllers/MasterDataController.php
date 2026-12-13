<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterDataController extends Controller
{
    public function criteriaStore(Request $request)
    {
        $request->merge(['bobot' => str_replace(',', '.', trim((string) $request->input('bobot')))]);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:kriteria,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'atribut' => ['required', 'in:cost,benefit'],
            'tipe_input' => ['required', 'in:angka,skor_1_5'],
            'bobot' => ['required', 'numeric', 'min:0.0001'],
        ]);
        $data['bobot_desimal'] = 0;
        $data['is_default'] = false;
        Kriteria::create($data);
        $this->normalizeWeights();
        return back()->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function criteriaUpdate(Request $request, Kriteria $kriteria)
    {
        $request->merge(['bobot' => str_replace(',', '.', trim((string) $request->input('bobot')))]);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:kriteria,kode,'.$kriteria->id],
            'nama' => ['required', 'string', 'max:255'], 'atribut' => ['required', 'in:cost,benefit'],
            'tipe_input' => ['required', 'in:angka,skor_1_5'], 'bobot' => ['required', 'numeric', 'min:0.0001'],
        ]);
        $kriteria->update($data); $this->normalizeWeights();
        return back()->with('success', 'Kriteria berhasil diubah.');
    }

    public function criteriaDestroy(Kriteria $kriteria)
    {
        $kriteria->delete(); $this->normalizeWeights();
        return back()->with('success', 'Kriteria berhasil dihapus.');
    }

    public function alternativeStore(Request $request)
    {
        $data = $request->validate(['kode' => ['required', 'string', 'max:20', 'unique:alternatif,kode'], 'nama' => ['required', 'string', 'max:255'], 'varian' => ['nullable', 'string', 'max:100'], 'keterangan' => ['nullable', 'string']]);
        $data['is_default'] = false; Alternatif::create($data);
        return back()->with('success', 'Alternatif berhasil ditambahkan.');
    }

    public function alternativeUpdate(Request $request, Alternatif $alternatif)
    {
        $data = $request->validate(['kode' => ['required', 'string', 'max:20', 'unique:alternatif,kode,'.$alternatif->id], 'nama' => ['required', 'string', 'max:255'], 'varian' => ['nullable', 'string', 'max:100'], 'keterangan' => ['nullable', 'string']]);
        $alternatif->update($data);
        return back()->with('success', 'Alternatif berhasil diubah.');
    }

    public function alternativeDestroy(Alternatif $alternatif)
    {
        $alternatif->delete(); return back()->with('success', 'Alternatif berhasil dihapus.');
    }

    public function reset()
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mereset preset penelitian.');
        }

        $this->resetPreset();
        return back()->with('success', 'Data berhasil dikembalikan ke preset penelitian.');
    }

    public function approveUser(User $user)
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menyetujui akun.');
        }

        $user->update(['status' => 'approved']);
        return back()->with('success', "Akun {$user->name} ({$user->email}) berhasil disetujui.");
    }

    public function rejectUser(User $user)
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menolak akun.');
        }

        $user->update(['status' => 'rejected']);
        return back()->with('success', "Pendaftaran akun {$user->name} ditolak.");
    }

    public function destroyUser(User $user)
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menghapus akun.');
        }

        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun sendiri.']);
        }

        $user->delete();
        return back()->with('success', "Akun {$user->name} berhasil dihapus.");
    }

    private function normalizeWeights(): void
    {
        $total = (float) Kriteria::sum('bobot');
        if ($total > 0) Kriteria::query()->each(function (Kriteria $k) use ($total) { $k->updateQuietly(['bobot_desimal' => round($k->bobot / $total, 4)]); });
    }

    private function resetPreset(): void
    {
        DB::transaction(function () {
            DB::table('hasil')->delete(); DB::table('nilai')->delete(); DB::table('kriteria')->delete(); DB::table('alternatif')->delete();
            $this->insertPreset();
        });
    }

    private function insertPreset(): void
    {
        $alts = [
            ['kode'=>'A1','nama'=>'Honda Vario 125','varian'=>'CBS'], ['kode'=>'A2','nama'=>'Honda Scoopy','varian'=>'Fashion'], ['kode'=>'A3','nama'=>'Honda BeAT','varian'=>'CBS'], ['kode'=>'A4','nama'=>'Yamaha Gear 125','varian'=>'Standard'],
        ];
        $thisAlt = [];
        foreach ($alts as $a) $thisAlt[] = array_merge($a, ['keterangan'=>'Alternatif preset penelitian','is_default'=>true,'created_at'=>now(),'updated_at'=>now()]);
        DB::table('alternatif')->insert($thisAlt); $a = DB::table('alternatif')->pluck('id','kode');
        $cs = [['C1','Harga pembelian (Rp)','cost','angka',4.24,.1873],['C2','Konsumsi BBM (km/L)','benefit','angka',3.4,.1502],['C3','Biaya perawatan (Rp/tahun)','cost','angka',3.04,.1343],['C4','Pajak tahunan (Rp/tahun)','cost','angka',2.8,.1237],['C5','Kenyamanan berkendara (skor 1-5)','benefit','skor_1_5',4.4,.1943],['C6','Fitur keselamatan (skor 1-5)','benefit','skor_1_5',4.76,.2102]];
        foreach ($cs as [$kode,$nama,$atribut,$tipe,$bobot,$desimal]) DB::table('kriteria')->insert(['kode'=>$kode,'nama'=>$nama,'atribut'=>$atribut,'tipe_input'=>$tipe,'bobot'=>$bobot,'bobot_desimal'=>$desimal,'is_default'=>true,'created_at'=>now(),'updated_at'=>now()]);
        $c = DB::table('kriteria')->pluck('id','kode'); $m=['A1'=>[24810000,51.7,384000,332720,3,5],'A2'=>[23376000,59,342000,315512,3,5],'A3'=>[19380000,60.6,342000,267560,4,4],'A4'=>[19495000,52,384000,268940,4,4]];
        foreach($m as $code=>$vals) foreach($vals as $i=>$v) DB::table('nilai')->insert(['alternatif_id'=>$a[$code],'kriteria_id'=>$c['C'.($i+1)],'nilai'=>$v,'created_at'=>now(),'updated_at'=>now()]);
    }
}
