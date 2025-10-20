<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaoHanhSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('BaoHanh')->insert([
            ['MaBaoHanh'=>'BH001','NgayBatDau'=>'2025-02-05','NgayKetThuc'=>'2026-02-05','TinhTrang'=>'Đang trong thời gian bảo hành','GhiChu'=>null,'MaSP'=>'SP001','MaKH'=>'KH001','MaDH'=>'DH001'],
            ['MaBaoHanh'=>'BH002','NgayBatDau'=>'2025-02-05','NgayKetThuc'=>'2027-02-05','TinhTrang'=>'Đang trong thời gian bảo hành','GhiChu'=>null,'MaSP'=>'SP002','MaKH'=>'KH002','MaDH'=>'DH002'],
        ]);
    }
}
