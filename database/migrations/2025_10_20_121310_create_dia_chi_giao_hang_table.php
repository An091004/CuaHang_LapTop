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
        Schema::create('DiaChiGiaoHang', function (Blueprint $table) {
            $table->string('MaDiaChi', 20)->primary();
            $table->string('HoTenNguoiNhan', 100);
            $table->string('SoDienThoai', 15);
            $table->text('DiaChiChiTiet');
            $table->string('PhuongXa', 100)->nullable();
            $table->string('QuanHuyen', 100)->nullable();
            $table->string('TinhThanh', 100)->nullable();
            $table->boolean('MacDinh')->default(false);
            $table->string('MaKH', 20)->nullable();

            $table->foreign('MaKH')->references('MaKH')->on('KhachHang')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DiaChiGiaoHang');
    }
};
