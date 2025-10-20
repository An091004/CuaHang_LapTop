<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhuyenMaiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('KhuyenMai')->insert([
            ['MaKM'=>'KM001','TenKM'=>'Giảm giá Tết Nguyên Đán 2025','LoaiKM'=>'Phần trăm','GiaTriKM'=>10,'DonViKM'=>'%','NgayBatDau'=>'2025-01-20','NgayKetThuc'=>'2025-02-15','DieuKienKM'=>'Áp dụng cho đơn hàng từ 10 triệu','SoLuongToiDa'=>1000,'DaSuDung'=>125,'TrangThai'=>'Hoạt động'],
            ['MaKM'=>'KM002','TenKM'=>'Flash Sale Cuối Tuần','LoaiKM'=>'Số tiền','GiaTriKM'=>1000000,'DonViKM'=>'VNĐ','NgayBatDau'=>'2025-02-10','NgayKetThuc'=>'2025-02-12','DieuKienKM'=>'Giới hạn 50 sản phẩm đầu tiên','SoLuongToiDa'=>50,'DaSuDung'=>38,'TrangThai'=>'Hoạt động'],
            ['MaKM'=>'KM003','TenKM'=>'Sinh Nhật Shop - Giảm 15%','LoaiKM'=>'Phần trăm','GiaTriKM'=>15,'DonViKM'=>'%','NgayBatDau'=>'2025-03-01','NgayKetThuc'=>'2025-03-10','DieuKienKM'=>'Tất cả sản phẩm','SoLuongToiDa'=>500,'DaSuDung'=>0,'TrangThai'=>'Chưa bắt đầu'],
        ]);
    }
}
