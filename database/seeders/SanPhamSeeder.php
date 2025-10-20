<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SanPhamSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('SanPham')->insert([
            ['MaSP'=>'SP001','TenSP'=>'Dell Inspiron 15 3520','Gia'=>15990000,'SoLuongTon'=>50,'HinhAnh'=>null,'MoTa'=>'Laptop văn phòng hiệu năng tốt, thiết kế thanh lịch, phù hợp học tập và làm việc','NgayNhap'=>'2025-01-15','GiaKM'=>14990000,'TrangThai'=>'Còn hàng','LuotXem'=>1250,'LuotBan'=>85,'BaoHanh'=>12,'MaThuongHieu'=>'TH001','MaCauHinh'=>'CH001'],
            ['MaSP'=>'SP002','TenSP'=>'HP Pavilion Gaming 15','Gia'=>22990000,'SoLuongTon'=>30,'HinhAnh'=>null,'MoTa'=>'Laptop gaming tầm trung, chơi game mượt mà, thiết kế hiện đại','NgayNhap'=>'2025-01-20','GiaKM'=>21990000,'TrangThai'=>'Còn hàng','LuotXem'=>890,'LuotBan'=>45,'BaoHanh'=>24,'MaThuongHieu'=>'TH002','MaCauHinh'=>'CH002'],
            ['MaSP'=>'SP003','TenSP'=>'Asus Vivobook 14','Gia'=>12990000,'SoLuongTon'=>40,'HinhAnh'=>null,'MoTa'=>'Laptop mỏng nhẹ, di động cao, pin trâu','NgayNhap'=>'2025-02-01','GiaKM'=>null,'TrangThai'=>'Còn hàng','LuotXem'=>650,'LuotBan'=>28,'BaoHanh'=>12,'MaThuongHieu'=>'TH003','MaCauHinh'=>'CH003'],
            ['MaSP'=>'SP004','TenSP'=>'MSI Katana 15','Gia'=>35990000,'SoLuongTon'=>15,'HinhAnh'=>null,'MoTa'=>'Laptop gaming cao cấp, RTX 4060, màn hình 240Hz','NgayNhap'=>'2025-01-25','GiaKM'=>33990000,'TrangThai'=>'Còn hàng','LuotXem'=>420,'LuotBan'=>12,'BaoHanh'=>24,'MaThuongHieu'=>'TH006','MaCauHinh'=>'CH004'],
            ['MaSP'=>'SP005','TenSP'=>'MacBook Air M2','Gia'=>28990000,'SoLuongTon'=>25,'HinhAnh'=>null,'MoTa'=>'MacBook Air chip M2 mới nhất, hiệu năng vượt trội, thiết kế siêu mỏng','NgayNhap'=>'2025-02-05','GiaKM'=>null,'TrangThai'=>'Còn hàng','LuotXem'=>1580,'LuotBan'=>65,'BaoHanh'=>12,'MaThuongHieu'=>'TH007','MaCauHinh'=>'CH005'],
            ['MaSP'=>'SP006','TenSP'=>'Lenovo ThinkPad E14','Gia'=>18990000,'SoLuongTon'=>35,'HinhAnh'=>null,'MoTa'=>'Laptop doanh nghiệp, bảo mật cao, bàn phím tốt','NgayNhap'=>'2025-01-28','GiaKM'=>17990000,'TrangThai'=>'Còn hàng','LuotXem'=>320,'LuotBan'=>18,'BaoHanh'=>24,'MaThuongHieu'=>'TH004','MaCauHinh'=>'CH003'],
        ]);
    }
}
