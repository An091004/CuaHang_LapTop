<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CTDonHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('CTDonHang')->insert([
            ['MaCTDH'=>'CTDH001','DonGia'=>14990000,'SoLuong'=>1,'ThanhTien'=>14990000,'BaoHanh'=>12,'MaDH'=>'DH001','MaSP'=>'SP001'],
            ['MaCTDH'=>'CTDH002','DonGia'=>21990000,'SoLuong'=>1,'ThanhTien'=>21990000,'BaoHanh'=>24,'MaDH'=>'DH002','MaSP'=>'SP002'],
            ['MaCTDH'=>'CTDH003','DonGia'=>12990000,'SoLuong'=>2,'ThanhTien'=>25980000,'BaoHanh'=>12,'MaDH'=>'DH003','MaSP'=>'SP003'],
        ]);
    }
}
