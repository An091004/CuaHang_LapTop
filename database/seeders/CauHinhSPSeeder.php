<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CauHinhSPSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('CauHinhSP')->insert([
            ['MaCauHinh' => 'CH001', 'CPU' => 'Intel Core i5-12500H', 'RAM' => '8GB DDR4 3200MHz', 'OCung' => 'SSD 512GB NVMe', 'CardDoHoa' => 'Intel Iris Xe Graphics', 'ManHinh' => '15.6\" FHD (1920x1080) IPS', 'HeDieuHanh' => 'Windows 11 Home', 'TrongLuong' => 1.8, 'Pin' => '3-cell 41Wh', 'KetNoi' => 'WiFi 6, Bluetooth 5.2, USB-C, HDMI', 'BaoMat' => 'TPM 2.0'],
            ['MaCauHinh' => 'CH002', 'CPU' => 'Intel Core i7-12700H', 'RAM' => '16GB DDR5 4800MHz', 'OCung' => 'SSD 1TB NVMe', 'CardDoHoa' => 'NVIDIA RTX 3050 4GB', 'ManHinh' => '15.6\" FHD 144Hz IPS', 'HeDieuHanh' => 'Windows 11 Home', 'TrongLuong' => 2.1, 'Pin' => '4-cell 56Wh', 'KetNoi' => 'WiFi 6E, Bluetooth 5.2, Thunderbolt 4', 'BaoMat' => 'Fingerprint, TPM 2.0'],
            ['MaCauHinh' => 'CH003', 'CPU' => 'AMD Ryzen 7 5800H', 'RAM' => '16GB DDR4 3200MHz', 'OCung' => 'SSD 512GB NVMe', 'CardDoHoa' => 'NVIDIA GTX 1650 4GB', 'ManHinh' => '14\" FHD (1920x1080) IPS', 'HeDieuHanh' => 'Windows 11 Home', 'TrongLuong' => 1.5, 'Pin' => '4-cell 63Wh', 'KetNoi' => 'WiFi 6, Bluetooth 5.1, USB-C', 'BaoMat' => 'Fingerprint'],
            ['MaCauHinh' => 'CH004', 'CPU' => 'Intel Core i9-13900H', 'RAM' => '32GB DDR5 5600MHz', 'OCung' => 'SSD 2TB NVMe', 'CardDoHoa' => 'NVIDIA RTX 4060 8GB', 'ManHinh' => '16\" QHD+ 240Hz IPS', 'HeDieuHanh' => 'Windows 11 Pro', 'TrongLuong' => 2.5, 'Pin' => '6-cell 90Wh', 'KetNoi' => 'WiFi 6E, Bluetooth 5.3, Thunderbolt 4', 'BaoMat' => 'Fingerprint, IR Camera, TPM 2.0'],
            ['MaCauHinh' => 'CH005', 'CPU' => 'Apple M2', 'RAM' => '16GB Unified Memory', 'OCung' => 'SSD 512GB', 'CardDoHoa' => 'Apple M2 8-core GPU', 'ManHinh' => '13.6\" Retina 2560x1664', 'HeDieuHanh' => 'macOS Ventura', 'TrongLuong' => 1.24, 'Pin' => '52.6Wh', 'KetNoi' => 'WiFi 6, Bluetooth 5.3, Thunderbolt/USB 4', 'BaoMat' => 'Touch ID, T2 Security'],
        ]);
    }
}
