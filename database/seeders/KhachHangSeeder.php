<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('KhachHang')->insert([
            ['MaKH'=>'KH001','NgaySinh'=>'1990-05-15','GioiTinh'=>'Nam','CCCD'=>'079090001234','DiemTichLuy'=>1200,'HangThanhVien'=>'Vàng','MaND'=>'ND001'],
            ['MaKH'=>'KH002','NgaySinh'=>'1995-08-20','GioiTinh'=>'Nữ','CCCD'=>'079095002345','DiemTichLuy'=>450,'HangThanhVien'=>'Đồng','MaND'=>'ND002'],
        ]);
    }
}
