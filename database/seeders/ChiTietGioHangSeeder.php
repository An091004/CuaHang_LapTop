<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietGioHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ChiTietGioHang')->insert([
            ['MaGioHang' => 'GH001', 'MaSP' => 'SP001', 'SoLuong' => 1, 'GiaTaiThoiDiem' => 14990000, 'NgayThem' => now()],
            ['MaGioHang' => 'GH002', 'MaSP' => 'SP002', 'SoLuong' => 1, 'GiaTaiThoiDiem' => 21990000, 'NgayThem' => now()],
            ['MaGioHang' => 'GH002', 'MaSP' => 'SP003', 'SoLuong' => 2, 'GiaTaiThoiDiem' => 12990000, 'NgayThem' => now()],
        ]);
    }
}
