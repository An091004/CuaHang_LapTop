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
        Schema::create('SanPham', function (Blueprint $table) {
            $table->string('MaSP', 20)->primary();
            $table->string('TenSP', 200);
            $table->decimal('Gia', 15, 2);
            $table->integer('SoLuongTon')->default(0);
            $table->text('HinhAnh')->nullable();
            $table->text('MoTa')->nullable();
            $table->date('NgayNhap')->nullable();
            $table->decimal('GiaKM', 15, 2)->nullable();
            $table->string('TrangThai', 50)->default('Còn hàng');
            $table->integer('LuotXem')->default(0);
            $table->integer('LuotBan')->default(0);
            $table->integer('BaoHanh')->default(12);
            $table->string('MaThuongHieu', 20)->nullable();
            $table->string('MaCauHinh', 20)->nullable();

            $table->foreign('MaThuongHieu')->references('MaThuongHieu')->on('ThuongHieu');
            $table->foreign('MaCauHinh')->references('MaCauHinh')->on('CauHinhSP');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('SanPham');
    }
};
