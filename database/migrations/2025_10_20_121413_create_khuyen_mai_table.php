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
        Schema::create('KhuyenMai', function (Blueprint $table) {
            $table->string('MaKM', 20)->primary();
            $table->string('TenKM', 200);
            $table->string('LoaiKM', 50)->nullable();
            $table->decimal('GiaTriKM', 15, 2)->nullable();
            $table->string('DonViKM', 20)->nullable();
            $table->date('NgayBatDau')->nullable();
            $table->date('NgayKetThuc')->nullable();
            $table->text('DieuKienKM')->nullable();
            $table->integer('SoLuongToiDa')->nullable();
            $table->integer('DaSuDung')->default(0);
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
        Schema::dropIfExists('KhuyenMai');
    }
};
