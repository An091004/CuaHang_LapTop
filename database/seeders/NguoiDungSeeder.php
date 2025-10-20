<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NguoiDungSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('NguoiDung')->insert([
            ['MaND'=>'ND001','HoTen'=>'Nguyễn Văn An','Email'=>'nguyenvana@email.com','MatKhau'=>'$2y$10$hashedpassword1','SoDienThoai'=>'0901234567','DiaChi'=>'123 Đường Lê Lợi, Q1, TP.HCM','VaiTro'=>'KhachHang','TrangThai'=>'Hoạt động','AnhDaiDien'=>null,'NgayTao'=>now(),'LanDangNhapCuoi'=>now()],
            ['MaND'=>'ND002','HoTen'=>'Trần Thị Bích','Email'=>'tranthib@email.com','MatKhau'=>'$2y$10$hashedpassword2','SoDienThoai'=>'0902345678','DiaChi'=>'456 Đường Nguyễn Huệ, Q1, TP.HCM','VaiTro'=>'KhachHang','TrangThai'=>'Hoạt động','AnhDaiDien'=>null,'NgayTao'=>now(),'LanDangNhapCuoi'=>now()],
            ['MaND'=>'ND003','HoTen'=>'Admin System','Email'=>'admin@laptop.com','MatKhau'=>'$2y$10$hashedpassword3','SoDienThoai'=>'0903456789','DiaChi'=>null,'VaiTro'=>'Admin','TrangThai'=>'Hoạt động','AnhDaiDien'=>null,'NgayTao'=>now(),'LanDangNhapCuoi'=>now()],
            ['MaND'=>'ND004','HoTen'=>'Lê Văn Cường','Email'=>'levanc@laptop.com','MatKhau'=>'$2y$10$hashedpassword4','SoDienThoai'=>'0904567890','DiaChi'=>'789 Đường Trần Hưng Đạo, Q5, TP.HCM','VaiTro'=>'NhanVien','TrangThai'=>'Hoạt động','AnhDaiDien'=>null,'NgayTao'=>now(),'LanDangNhapCuoi'=>now()],
            ['MaND'=>'ND005','HoTen'=>'Phạm Thị Dung','Email'=>'phamthid@laptop.com','MatKhau'=>'$2y$10$hashedpassword5','SoDienThoai'=>'0905678901','DiaChi'=>'321 Đường Võ Văn Tần, Q3, TP.HCM','VaiTro'=>'NhanVien','TrangThai'=>'Hoạt động','AnhDaiDien'=>null,'NgayTao'=>now(),'LanDangNhapCuoi'=>now()],
        ]);
    }
}
