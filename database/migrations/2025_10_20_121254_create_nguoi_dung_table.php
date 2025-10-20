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
        Schema::create('NguoiDung', function (Blueprint $table) {
            $table->string('MaND', 20)->primary();
            $table->string('HoTen', 100);
            $table->string('Email', 100)->unique();
            $table->string('MatKhau', 255);
            $table->string('SoDienThoai', 15)->nullable();
            $table->text('DiaChi')->nullable();
            $table->string('VaiTro', 20)->default('KhachHang');
            $table->string('TrangThai', 20)->default('Hoạt động');
            $table->text('AnhDaiDien')->nullable();
            $table->timestamp('NgayTao')->useCurrent();
            $table->timestamp('LanDangNhapCuoi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('NguoiDung');
    }
};
