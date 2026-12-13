<?php

namespace Tests\Unit;

use App\Services\TopsisService;
use PHPUnit\Framework\TestCase;

class TopsisServiceTest extends TestCase
{
    public function test_topsis_calculation_matches_report_values(): void
    {
        $alternatives = [
            ['id' => 1, 'kode' => 'A1', 'nama' => 'Honda Vario 125', 'varian' => 'CBS'],
            ['id' => 2, 'kode' => 'A2', 'nama' => 'Honda Scoopy', 'varian' => 'Fashion'],
            ['id' => 3, 'kode' => 'A3', 'nama' => 'Honda BeAT', 'varian' => 'CBS'],
            ['id' => 4, 'kode' => 'A4', 'nama' => 'Yamaha Gear 125', 'varian' => 'Standard'],
        ];

        $criteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga pembelian (Rp)', 'atribut' => 'cost', 'tipe_input' => 'angka', 'bobot' => 4.24, 'bobot_desimal' => 0.1873],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Konsumsi BBM (km/L)', 'atribut' => 'benefit', 'tipe_input' => 'angka', 'bobot' => 3.40, 'bobot_desimal' => 0.1502],
            ['id' => 3, 'kode' => 'C3', 'nama' => 'Biaya perawatan (Rp/tahun)', 'atribut' => 'cost', 'tipe_input' => 'angka', 'bobot' => 3.04, 'bobot_desimal' => 0.1343],
            ['id' => 4, 'kode' => 'C4', 'nama' => 'Pajak tahunan (Rp/tahun)', 'atribut' => 'cost', 'tipe_input' => 'angka', 'bobot' => 2.80, 'bobot_desimal' => 0.1237],
            ['id' => 5, 'kode' => 'C5', 'nama' => 'Kenyamanan berkendara (skor 1-5)', 'atribut' => 'benefit', 'tipe_input' => 'skor_1_5', 'bobot' => 4.40, 'bobot_desimal' => 0.1943],
            ['id' => 6, 'kode' => 'C6', 'nama' => 'Fitur keselamatan (skor 1-5)', 'atribut' => 'benefit', 'tipe_input' => 'skor_1_5', 'bobot' => 4.76, 'bobot_desimal' => 0.2102],
        ];

        $values = [
            1 => [1 => 24810000, 2 => 51.7, 3 => 384000, 4 => 332720, 5 => 3, 6 => 5],
            2 => [1 => 23376000, 2 => 59.0, 3 => 342000, 4 => 315512, 5 => 3, 6 => 5],
            3 => [1 => 19380000, 2 => 60.6, 3 => 342000, 4 => 267560, 5 => 4, 6 => 4],
            4 => [1 => 19495000, 2 => 52.0, 3 => 384000, 4 => 268940, 5 => 4, 6 => 4],
        ];

        $service = new TopsisService();
        $result = $service->calculate($alternatives, $criteria, $values);

        $this->assertEquals(4, count($result['ranking']));
        $this->assertEquals('A3', $result['ranking'][0]['kode']);
        $this->assertEquals('A4', $result['ranking'][1]['kode']);
        $this->assertEquals('A2', $result['ranking'][2]['kode']);
        $this->assertEquals('A1', $result['ranking'][3]['kode']);

        $this->assertEqualsWithDelta(0.6384, $result['ranking'][0]['nilai_v'], 0.0005);
        $this->assertEqualsWithDelta(0.5843, $result['ranking'][1]['nilai_v'], 0.0005);
        $this->assertEqualsWithDelta(0.4459, $result['ranking'][2]['nilai_v'], 0.0005);
        $this->assertEqualsWithDelta(0.3616, $result['ranking'][3]['nilai_v'], 0.0005);
    }
}
