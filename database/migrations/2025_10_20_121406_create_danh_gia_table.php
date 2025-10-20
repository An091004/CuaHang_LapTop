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
        Schema::create('DanhGia', function (Blueprint $table) {
            $table->string('MaDG', 20)->primary();
            $table->text('NoiDung')->nullable();
            $table->integer('SoSao')->check('SoSao between 1 and 5');
            $table->text('PhanHoi')->nullable();
            $table->string('TrangThai', 20)->default('Chờ duyệt');
            $table->timestamp('NgayDG')->useCurrent();
            $table->string('MaSP', 20)->nullable();
            $table->string('MaKH', 20)->nullable();
            $table->string('MaDH', 20)->nullable();

            $table->foreign('MaSP')->references('MaSP')->on('SanPham')->onDelete('cascade');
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
        Schema::dropIfExists('DanhGia');
    }
};
