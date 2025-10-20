<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('DonHang')->insert([
            ['MaDH'=>'DH001','NgayDat'=>'2025-02-03 10:30:00','TongTien'=>14990000,'PhiVanChuyen'=>30000,'GiamGia'=>500000,'TongThanhToan'=>14520000,'DiaChiGiaoHang'=>'123 Đường Lê Lợi, Phường Bến Nghé, Quận 1, TP.HCM','GhiChu'=>'Giao giờ hành chính','PTTT'=>'COD','TrangThaiThanhToan'=>'Đã thanh toán','TrangThaiDonHang'=>'Đã giao','MaKH'=>'KH001','MaNV'=>'NV002','MaVoucher'=>'VC001'],
            ['MaDH'=>'DH002','NgayDat'=>'2025-02-05 14:20:00','TongTien'=>21990000,'PhiVanChuyen'=>50000,'GiamGia'=>0,'TongThanhToan'=>22040000,'DiaChiGiaoHang'=>'456 Đường Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP.HCM','GhiChu'=>null,'PTTT'=>'Chuyển khoản','TrangThaiThanhToan'=>'Đã thanh toán','TrangThaiDonHang'=>'Đang giao','MaKH'=>'KH002','MaNV'=>'NV002','MaVoucher'=>null],
            ['MaDH'=>'DH003','NgayDat'=>'2025-02-08 09:15:00','TongTien'=>25980000,'PhiVanChuyen'=>30000,'GiamGia'=>1300000,'TongThanhToan'=>24710000,'DiaChiGiaoHang'=>'88 Đường Cách Mạng Tháng 8, Phường 7, Quận 3, TP.HCM','GhiChu'=>'Gọi trước khi giao','PTTT'=>'COD','TrangThaiThanhToan'=>'Chưa thanh toán','TrangThaiDonHang'=>'Đang xử lý','MaKH'=>'KH001','MaNV'=>'NV002','MaVoucher'=>null],
        ]);
    }
}
