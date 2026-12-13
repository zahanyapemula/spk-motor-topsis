<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (['riwayat_uji_bobot', 'hasil', 'nilai', 'kriteria', 'alternatif', 'users'] as $table) {
            DB::table($table)->delete();
        }
        Schema::enableForeignKeyConstraints();

        User::create(['name' => 'Administrator SPK', 'email' => 'admin@spk.test', 'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Mahasiswa Evaluator', 'email' => 'mahasiswa@spk.test', 'password' => Hash::make('password'), 'role' => 'mahasiswa']);

        $alternatives = [
            ['kode' => 'A1', 'nama' => 'Honda Vario 125', 'varian' => 'CBS'],
            ['kode' => 'A2', 'nama' => 'Honda Scoopy', 'varian' => 'Fashion'],
            ['kode' => 'A3', 'nama' => 'Honda BeAT', 'varian' => 'CBS'],
            ['kode' => 'A4', 'nama' => 'Yamaha Gear 125', 'varian' => 'Standard'],
        ];
        foreach ($alternatives as &$a) { $a += ['keterangan' => 'Alternatif preset penelitian', 'is_default' => true, 'created_at' => now(), 'updated_at' => now()]; }
        unset($a);
        DB::table('alternatif')->insert($alternatives);

        $criteria = [
            ['kode' => 'C1', 'nama' => 'Harga pembelian (Rp)', 'atribut' => 'cost', 'tipe_input' => 'angka', 'bobot' => 4.24, 'bobot_desimal' => 0.1873],
            ['kode' => 'C2', 'nama' => 'Konsumsi BBM (km/L)', 'atribut' => 'benefit', 'tipe_input' => 'angka', 'bobot' => 3.40, 'bobot_desimal' => 0.1502],
            ['kode' => 'C3', 'nama' => 'Biaya perawatan (Rp/tahun)', 'atribut' => 'cost', 'tipe_input' => 'angka', 'bobot' => 3.04, 'bobot_desimal' => 0.1343],
            ['kode' => 'C4', 'nama' => 'Pajak tahunan (Rp/tahun)', 'atribut' => 'cost', 'tipe_input' => 'angka', 'bobot' => 2.80, 'bobot_desimal' => 0.1237],
            ['kode' => 'C5', 'nama' => 'Kenyamanan berkendara (skor 1-5)', 'atribut' => 'benefit', 'tipe_input' => 'skor_1_5', 'bobot' => 4.40, 'bobot_desimal' => 0.1943],
            ['kode' => 'C6', 'nama' => 'Fitur keselamatan (skor 1-5)', 'atribut' => 'benefit', 'tipe_input' => 'skor_1_5', 'bobot' => 4.76, 'bobot_desimal' => 0.2102],
        ];
        foreach ($criteria as &$c) { $c += ['is_default' => true, 'created_at' => now(), 'updated_at' => now()]; }
        unset($c);
        DB::table('kriteria')->insert($criteria);

        $alt = DB::table('alternatif')->pluck('id', 'kode');
        $crit = DB::table('kriteria')->pluck('id', 'kode');
        $matrix = [
            'A1' => [24810000, 51.7, 384000, 332720, 3, 5],
            'A2' => [23376000, 59.0, 342000, 315512, 3, 5],
            'A3' => [19380000, 60.6, 342000, 267560, 4, 4],
            'A4' => [19495000, 52.0, 384000, 268940, 4, 4],
        ];
        foreach ($matrix as $ak => $values) {
            foreach ($values as $index => $value) {
                DB::table('nilai')->insert(['alternatif_id' => $alt[$ak], 'kriteria_id' => $crit['C'.($index + 1)], 'nilai' => $value, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        $results = [
            ['A3', 0.525700, 0.928200, 0.638400, 1], ['A4', 0.612800, 0.861500, 0.584300, 2],
            ['A2', 0.768200, 0.618200, 0.445900, 3], ['A1', 0.928200, 0.525700, 0.361600, 4],
        ];
        foreach ($results as [$code, $dp, $dm, $v, $rank]) {
            DB::table('hasil')->insert(['sesi_id' => 'preset', 'alternatif_id' => $alt[$code], 'd_plus' => $dp, 'd_minus' => $dm, 'nilai_v' => $v, 'peringkat' => $rank, 'created_at' => now()]);
        }
    }
}
