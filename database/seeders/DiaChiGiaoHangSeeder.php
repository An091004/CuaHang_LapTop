<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaChiGiaoHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('DiaChiGiaoHang')->insert([
            ['MaDiaChi'=>'DC001','HoTenNguoiNhan'=>'Nguyễn Văn An','SoDienThoai'=>'0901234567','DiaChiChiTiet'=>'123 Đường Lê Lợi','PhuongXa'=>'Phường Bến Nghé','QuanHuyen'=>'Quận 1','TinhThanh'=>'TP.HCM','MacDinh'=>true,'MaKH'=>'KH001'],
            ['MaDiaChi'=>'DC002','HoTenNguoiNhan'=>'Trần Thị Bích','SoDienThoai'=>'0902345678','DiaChiChiTiet'=>'456 Đường Nguyễn Huệ','PhuongXa'=>'Phường Bến Nghé','QuanHuyen'=>'Quận 1','TinhThanh'=>'TP.HCM','MacDinh'=>true,'MaKH'=>'KH002'],
            ['MaDiaChi'=>'DC003','HoTenNguoiNhan'=>'Nguyễn Văn An','SoDienThoai'=>'0901234567','DiaChiChiTiet'=>'88 Đường Cách Mạng Tháng 8','PhuongXa'=>'Phường 7','QuanHuyen'=>'Quận 3','TinhThanh'=>'TP.HCM','MacDinh'=>false,'MaKH'=>'KH001'],
        ]);
    }
}
