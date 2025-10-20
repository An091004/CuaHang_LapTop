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
        Schema::create('DanhMuc_SanPham', function (Blueprint $table) {
            $table->string('MaDanhMuc', 20);
            $table->string('MaSP', 20);
            $table->primary(['MaDanhMuc', 'MaSP']);
            $table->foreign('MaDanhMuc')->references('MaDanhMuc')->on('DanhMuc');
            $table->foreign('MaSP')->references('MaSP')->on('SanPham')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DanhMuc_SanPham');
    }
};
