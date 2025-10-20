<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            ThuongHieuSeeder::class,
            CauHinhSPSeeder::class,
            DanhMucSeeder::class,
            SanPhamSeeder::class,
            DanhMucSanPhamSeeder::class,
            NguoiDungSeeder::class,
            KhachHangSeeder::class,
            NhanVienSeeder::class,
            DiaChiGiaoHangSeeder::class,
            GioHangSeeder::class,
            ChiTietGioHangSeeder::class,
            KhuyenMaiSeeder::class,
            KhuyenMaiSanPhamSeeder::class,
            NhaCungCapSeeder::class,
            DonHangSeeder::class,
            CTDonHangSeeder::class,
            LichSuDonHangSeeder::class,
            BaoHanhSeeder::class,
            DanhGiaSeeder::class,
        ]);
    }
}
