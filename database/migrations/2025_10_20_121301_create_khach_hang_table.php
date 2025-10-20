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
        Schema::create('KhachHang', function (Blueprint $table) {
            $table->string('MaKH', 20)->primary();
            $table->date('NgaySinh')->nullable();
            $table->string('GioiTinh', 10)->nullable();
            $table->string('CCCD', 20)->nullable();
            $table->integer('DiemTichLuy')->default(0);
            $table->string('HangThanhVien', 20)->default('Đồng');
            $table->string('MaND', 20)->nullable();

            $table->foreign('MaND')->references('MaND')->on('NguoiDung')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('KhachHang');
    }
};
