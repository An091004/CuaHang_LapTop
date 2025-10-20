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
        Schema::create('BaoHanh', function (Blueprint $table) {
            $table->string('MaBaoHanh', 20)->primary();
            $table->date('NgayBatDau');
            $table->date('NgayKetThuc');
            $table->string('TinhTrang', 100)->nullable();
            $table->text('GhiChu')->nullable();
            $table->string('MaSP', 20)->nullable();
            $table->string('MaKH', 20)->nullable();
            $table->string('MaDH', 20)->nullable();

            $table->foreign('MaSP')->references('MaSP')->on('SanPham');
            $table->foreign('MaKH')->references('MaKH')->on('KhachHang');
            $table->foreign('MaDH')->references('MaDH')->on('DonHang');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('BaoHanh');
    }
};
