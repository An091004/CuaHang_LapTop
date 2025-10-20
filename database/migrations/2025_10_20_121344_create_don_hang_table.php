<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('DonHang', function (Blueprint $table) {
            $table->string('MaDH', 20)->primary();
            $table->timestamp('NgayDat')->useCurrent();
            $table->decimal('TongTien', 15, 2);
            $table->decimal('PhiVanChuyen', 15, 2)->default(0);
            $table->decimal('GiamGia', 15, 2)->default(0);
            $table->decimal('TongThanhToan', 15, 2);
            $table->text('DiaChiGiaoHang');
            $table->text('GhiChu')->nullable();
            $table->string('PTTT', 50)->nullable();
            $table->string('TrangThaiThanhToan', 50)->default('Chưa thanh toán');
            $table->string('TrangThaiDonHang', 50)->default('Chờ xác nhận');
            $table->string('MaKH', 20)->nullable();
            $table->string('MaNV', 20)->nullable();
            $table->string('MaVoucher', 20)->nullable();

            $table->foreign('MaKH')->references('MaKH')->on('KhachHang');
            $table->foreign('MaNV')->references('MaNV')->on('NhanVien');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DonHang');
    }
};
