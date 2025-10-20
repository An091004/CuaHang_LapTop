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
        Schema::create('NhanVien', function (Blueprint $table) {
            $table->string('MaNV', 20)->primary();
            $table->string('ChucVu', 50)->nullable();
            $table->date('NgayVaoLam')->nullable();
            $table->decimal('Luong', 15, 2)->nullable();
            $table->string('CMND', 20)->nullable();
            $table->string('PhongBan', 50)->nullable();
            $table->string('MaND', 20)->nullable();
            $table->string('MaQuanLy', 20)->nullable();

            $table->foreign('MaND')->references('MaND')->on('NguoiDung')->onDelete('cascade');
        });

        Schema::table('NhanVien', function (Blueprint $table) {
            $table->foreign('MaQuanLy')->references('MaNV')->on('NhanVien')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('NhanVien');
    }
};
