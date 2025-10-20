<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhGiaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('DanhGia')->insert([
            ['MaDG'=>'DG001','NoiDung'=>'Laptop rất tốt, giao hàng nhanh. Đóng gói cẩn thận. Sẽ ủng hộ shop tiếp!','SoSao'=>5,'PhanHoi'=>'Cảm ơn bạn đã tin tưởng shop!','TrangThai'=>'Đã duyệt','NgayDG'=>'2025-02-06 10:00:00','MaSP'=>'SP001','MaKH'=>'KH001','MaDH'=>'DH001'],
            ['MaDG'=>'DG002','NoiDung'=>'Sản phẩm đúng mô tả, máy chạy mượt. Giá hơi cao nhưng chất lượng ok','SoSao'=>4,'PhanHoi'=>null,'TrangThai'=>'Đã duyệt','NgayDG'=>'2025-02-07 15:30:00','MaSP'=>'SP002','MaKH'=>'KH002','MaDH'=>'DH002'],
            ['MaDG'=>'DG003','NoiDung'=>'Máy đẹp, nhẹ, pin trâu. Đang dùng rất hài lòng','SoSao'=>5,'PhanHoi'=>null,'TrangThai'=>'Chờ duyệt','NgayDG'=>'2025-02-09 09:00:00','MaSP'=>'SP003','MaKH'=>'KH002','MaDH'=>null],
        ]);
    }
}
