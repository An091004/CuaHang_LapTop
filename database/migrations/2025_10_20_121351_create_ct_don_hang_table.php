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
        Schema::create('CTDonHang', function (Blueprint $table) {
            $table->string('MaCTDH', 20)->primary();
            $table->decimal('DonGia', 15, 2);
            $table->integer('SoLuong');
            $table->decimal('ThanhTien', 15, 2);
            $table->integer('BaoHanh')->nullable();
            $table->string('MaDH', 20)->nullable();
            $table->string('MaSP', 20)->nullable();

            $table->foreign('MaDH')->references('MaDH')->on('DonHang')->onDelete('cascade');
            $table->foreign('MaSP')->references('MaSP')->on('SanPham');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CTDonHang');
    }
};
