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
        Schema::create('LichSuDonHang', function (Blueprint $table) {
            $table->string('MaLichSu', 20)->primary();
            $table->string('TrangThai', 50);
            $table->text('GhiChu')->nullable();
            $table->timestamp('NgayCapNhat')->useCurrent();
            $table->string('MaDH', 20)->nullable();
            $table->string('MaNV', 20)->nullable();

            $table->foreign('MaDH')->references('MaDH')->on('DonHang')->onDelete('cascade');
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
        Schema::dropIfExists('LichSuDonHang');
    }
};
