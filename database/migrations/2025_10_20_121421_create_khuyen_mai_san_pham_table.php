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
        Schema::create('KhuyenMai_SanPham', function (Blueprint $table) {
            $table->string('MaKM', 20);
            $table->string('MaSP', 20);
            $table->primary(['MaKM', 'MaSP']);
            $table->foreign('MaKM')->references('MaKM')->on('KhuyenMai')->onDelete('cascade');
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
        Schema::dropIfExists('KhuyenMai_SanPham');
    }
};
