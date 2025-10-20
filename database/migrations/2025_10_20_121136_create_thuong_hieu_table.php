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
        Schema::create('ThuongHieu', function (Blueprint $table) {
            $table->string('MaThuongHieu', 20)->primary();
            $table->string('TenThuongHieu', 100);
            $table->string('QuocGia', 50)->nullable();
            $table->string('Website', 200)->nullable();
            $table->text('Logo')->nullable();
            $table->text('MoTa')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ThuongHieu');
    }
};
