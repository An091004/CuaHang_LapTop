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
        Schema::create('NhaCungCap', function (Blueprint $table) {
            $table->string('MaNCC', 20)->primary();
            $table->string('TenNCC', 200);
            $table->text('DiaChi')->nullable();
            $table->string('SoDienThoai', 15)->nullable();
            $table->string('Email', 100)->nullable();
            $table->string('NguoiLienHe', 100)->nullable();
            $table->string('TrangThai', 20)->default('Hoạt động');
        });
    }   

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('NhaCungCap');
    }
};
