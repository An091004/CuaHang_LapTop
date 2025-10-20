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
        Schema::create('ChiTietGioHang', function (Blueprint $table) {
            $table->string('MaGioHang', 20);
            $table->string('MaSP', 20);
            $table->integer('SoLuong')->default(1);
            $table->decimal('GiaTaiThoiDiem', 15, 2)->nullable();
            $table->timestamp('NgayThem')->useCurrent();

            $table->primary(['MaGioHang', 'MaSP']);
            $table->foreign('MaGioHang')->references('MaGioHang')->on('GioHang')->onDelete('cascade');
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
        Schema::dropIfExists('ChiTietGioHang');
    }
};
