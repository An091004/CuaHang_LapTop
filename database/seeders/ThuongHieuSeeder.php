<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThuongHieuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ThuongHieu')->insert([
            ['MaThuongHieu' => 'TH001', 'TenThuongHieu' => 'Dell', 'QuocGia' => 'Mỹ', 'Website' => 'https://www.dell.com', 'Logo' => null, 'MoTa' => 'Thương hiệu máy tính hàng đầu thế giới'],
            ['MaThuongHieu' => 'TH002', 'TenThuongHieu' => 'HP', 'QuocGia' => 'Mỹ', 'Website' => 'https://www.hp.com', 'Logo' => null, 'MoTa' => 'Hewlett-Packard - Công nghệ tin cậy'],
            ['MaThuongHieu' => 'TH003', 'TenThuongHieu' => 'Asus', 'QuocGia' => 'Đài Loan', 'Website' => 'https://www.asus.com', 'Logo' => null, 'MoTa' => 'Thương hiệu laptop gaming và công nghệ'],
            ['MaThuongHieu' => 'TH004', 'TenThuongHieu' => 'Lenovo', 'QuocGia' => 'Trung Quốc', 'Website' => 'https://www.lenovo.com', 'Logo' => null, 'MoTa' => 'Thương hiệu laptop doanh nghiệp'],
            ['MaThuongHieu' => 'TH005', 'TenThuongHieu' => 'Acer', 'QuocGia' => 'Đài Loan', 'Website' => 'https://www.acer.com', 'Logo' => null, 'MoTa' => 'Laptop giá tốt, hiệu năng cao'],
            ['MaThuongHieu' => 'TH006', 'TenThuongHieu' => 'MSI', 'QuocGia' => 'Đài Loan', 'Website' => 'https://www.msi.com', 'Logo' => null, 'MoTa' => 'Chuyên laptop gaming cao cấp'],
            ['MaThuongHieu' => 'TH007', 'TenThuongHieu' => 'Apple', 'QuocGia' => 'Mỹ', 'Website' => 'https://www.apple.com', 'Logo' => null, 'MoTa' => 'MacBook - Đỉnh cao công nghệ'],
        ]);
    }
}
