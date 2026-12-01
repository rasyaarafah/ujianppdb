<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['PPLG', 'Pengembangan Perangkat Lunak dan Gim'],
            ['TJKT', 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['DKV',  'Desain Komunikasi Visual'],
            ['AKL',  'Akuntansi dan Keuangan Lembaga'],
        ] as [$kode, $nama]) {
            Jurusan::updateOrCreate(['kode' => $kode], ['nama' => $nama]);
        }
    }
}
