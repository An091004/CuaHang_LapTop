<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('DanhMuc')->insert([
            ['MaDanhMuc' => 'DM001', 'TenDanhMuc' => 'Laptop Văn Phòng', 'MoTa' => 'Laptop phù hợp công việc văn phòng, học tập', 'DanhMucCha' => null, 'ThuTu' => 1],
            ['MaDanhMuc' => 'DM002', 'TenDanhMuc' => 'Laptop Gaming', 'MoTa' => 'Laptop chơi game hiệu năng cao', 'DanhMucCha' => null, 'ThuTu' => 2],
            ['MaDanhMuc' => 'DM003', 'TenDanhMuc' => 'Laptop Đồ Họa', 'MoTa' => 'Laptop cho thiết kế, render', 'DanhMucCha' => null, 'ThuTu' => 3],
            ['MaDanhMuc' => 'DM004', 'TenDanhMuc' => 'Laptop Mỏng Nhẹ', 'MoTa' => 'Laptop di động, thời lượng pin cao', 'DanhMucCha' => null, 'ThuTu' => 4],
            ['MaDanhMuc' => 'DM005', 'TenDanhMuc' => 'Laptop Doanh Nghiệp', 'MoTa' => 'Laptop cho doanh nghiệp, bảo mật cao', 'DanhMucCha' => null, 'ThuTu' => 5],
            ['MaDanhMuc' => 'DM006', 'TenDanhMuc' => 'Phụ Kiện Laptop', 'MoTa' => 'Phụ kiện và linh kiện', 'DanhMucCha' => null, 'ThuTu' => 6],
            ['MaDanhMuc' => 'DM007', 'TenDanhMuc' => 'Gaming Gear', 'MoTa' => 'Chuột, bàn phím, tai nghe gaming', 'DanhMucCha' => 'DM006', 'ThuTu' => 1],
            ['MaDanhMuc' => 'DM008', 'TenDanhMuc' => 'Balo - Túi xách', 'MoTa' => 'Balo, túi đựng laptop', 'DanhMucCha' => 'DM006', 'ThuTu' => 2],
        ]);
    }
}
