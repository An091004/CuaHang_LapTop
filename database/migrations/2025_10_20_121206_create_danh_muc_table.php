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
        Schema::create('DanhMuc', function (Blueprint $table) {
            $table->string('MaDanhMuc', 20)->primary();
            $table->string('TenDanhMuc', 100);
            $table->text('MoTa')->nullable();
            $table->string('DanhMucCha', 20)->nullable();
            $table->integer('ThuTu')->default(0);
        });

        Schema::table('DanhMuc', function (Blueprint $table) {
            $table->foreign('DanhMucCha')->references('MaDanhMuc')->on('DanhMuc')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DanhMuc');
    }
};
