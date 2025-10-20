<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhaCungCapSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('NhaCungCap')->insert([
            ['MaNCC'=>'NCC001','TenNCC'=>'Công Ty TNHH Dell Việt Nam','DiaChi'=>'123 Đường Pasteur, Q1, TP.HCM','SoDienThoai'=>'02839101234','Email'=>'sales@dell.vn','NguoiLienHe'=>'Nguyễn Văn A','TrangThai'=>'Hoạt động'],
            ['MaNCC'=>'NCC002','TenNCC'=>'Công Ty CP HP Vietnam','DiaChi'=>'456 Đường Nguyễn Văn Cừ, Q5, TP.HCM','SoDienThoai'=>'02838765432','Email'=>'info@hp.vn','NguoiLienHe'=>'Trần Thị B','TrangThai'=>'Hoạt động'],
            ['MaNCC'=>'NCC003','TenNCC'=>'Asus Computer Vietnam','DiaChi'=>'789 Đường Điện Biên Phủ, Bình Thạnh, TP.HCM','SoDienThoai'=>'02835556789','Email'=>'contact@asus.vn','NguoiLienHe'=>'Lê Văn C','TrangThai'=>'Hoạt động'],
        ]);
    }
}
