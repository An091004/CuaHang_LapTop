<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucSanPhamSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('DanhMuc_SanPham')->insert([
            ['MaDanhMuc'=>'DM001','MaSP'=>'SP001'],
            ['MaDanhMuc'=>'DM002','MaSP'=>'SP002'],
            ['MaDanhMuc'=>'DM001','MaSP'=>'SP003'],
            ['MaDanhMuc'=>'DM004','MaSP'=>'SP003'],
            ['MaDanhMuc'=>'DM002','MaSP'=>'SP004'],
            ['MaDanhMuc'=>'DM004','MaSP'=>'SP005'],
            ['MaDanhMuc'=>'DM005','MaSP'=>'SP006'],
        ]);
    }
}
