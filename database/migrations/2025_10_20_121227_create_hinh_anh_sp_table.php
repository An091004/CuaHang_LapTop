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
        Schema::create('HinhAnhSP', function (Blueprint $table) {
            $table->string('MaHinhAnh', 20)->primary();
            $table->text('DuongDan');
            $table->string('MoTa', 200)->nullable();
            $table->integer('ThuTu')->default(0);
            $table->string('MaSP', 20)->nullable();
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
        Schema::dropIfExists('HinhAnhSP');
    }
};
