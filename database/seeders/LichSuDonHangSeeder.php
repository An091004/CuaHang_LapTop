<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichSuDonHangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('LichSuDonHang')->insert([
            ['MaLichSu'=>'LS001','TrangThai'=>'Chờ xác nhận','GhiChu'=>'Đơn hàng mới được tạo','NgayCapNhat'=>'2025-02-03 10:30:00','MaDH'=>'DH001','MaNV'=>'NV002'],
            ['MaLichSu'=>'LS002','TrangThai'=>'Đã xác nhận','GhiChu'=>'Đã xác nhận đơn hàng','NgayCapNhat'=>'2025-02-03 11:00:00','MaDH'=>'DH001','MaNV'=>'NV002'],
            ['MaLichSu'=>'LS003','TrangThai'=>'Đang giao','GhiChu'=>'Đơn hàng đang được vận chuyển','NgayCapNhat'=>'2025-02-04 08:00:00','MaDH'=>'DH001','MaNV'=>'NV002'],
            ['MaLichSu'=>'LS004','TrangThai'=>'Đã giao','GhiChu'=>'Giao hàng thành công','NgayCapNhat'=>'2025-02-05 16:30:00','MaDH'=>'DH001','MaNV'=>'NV002'],
            ['MaLichSu'=>'LS005','TrangThai'=>'Chờ xác nhận','GhiChu'=>'Đơn hàng mới được tạo','NgayCapNhat'=>'2025-02-05 14:20:00','MaDH'=>'DH002','MaNV'=>'NV002'],
            ['MaLichSu'=>'LS006','TrangThai'=>'Đã xác nhận','GhiChu'=>'Đã xác nhận và đóng gói','NgayCapNhat'=>'2025-02-05 15:00:00','MaDH'=>'DH002','MaNV'=>'NV002'],
            ['MaLichSu'=>'LS007','TrangThai'=>'Đang giao','GhiChu'=>'Shipper đã nhận hàng','NgayCapNhat'=>'2025-02-06 09:00:00','MaDH'=>'DH002','MaNV'=>'NV002'],
        ]);
    }
}
