<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhanVienSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('NhanVien')->insert([
            ['MaNV'=>'NV001','ChucVu'=>'Quản lý','NgayVaoLam'=>'2023-01-15','Luong'=>15000000,'CMND'=>'079080003456','PhongBan'=>'Kinh doanh','MaND'=>'ND004','MaQuanLy'=>null],
            ['MaNV'=>'NV002','ChucVu'=>'Nhân viên bán hàng','NgayVaoLam'=>'2023-06-01','Luong'=>10000000,'CMND'=>'079085004567','PhongBan'=>'Kinh doanh','MaND'=>'ND005','MaQuanLy'=>'NV001'],
        ]);
    }
}
