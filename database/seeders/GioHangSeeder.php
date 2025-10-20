<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GioHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('GioHang')->insert([
            ['MaGioHang' => 'GH001', 'MaND' => 'ND001', 'NgayTao' => now(), 'NgayCapNhat' => now()],
            ['MaGioHang' => 'GH002', 'MaND' => 'ND002', 'NgayTao' => now(), 'NgayCapNhat' => now()],
        ]);
    }
}
