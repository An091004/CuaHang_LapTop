<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhuyenMaiSanPhamSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('KhuyenMai_SanPham')->insert([
            ['MaKM'=>'KM001','MaSP'=>'SP001'],
            ['MaKM'=>'KM001','MaSP'=>'SP002'],
            ['MaKM'=>'KM001','MaSP'=>'SP006'],
            ['MaKM'=>'KM002','MaSP'=>'SP003'],
        ]);
    }
}
