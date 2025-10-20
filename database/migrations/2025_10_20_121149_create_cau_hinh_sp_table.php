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
        Schema::create('CauHinhSP', function (Blueprint $table) {
            $table->string('MaCauHinh', 20)->primary();
            $table->string('CPU', 100)->nullable();
            $table->string('RAM', 50)->nullable();
            $table->string('OCung', 100)->nullable();
            $table->string('CardDoHoa', 100)->nullable();
            $table->string('ManHinh', 100)->nullable();
            $table->string('HeDieuHanh', 50)->nullable();
            $table->decimal('TrongLuong', 5, 2)->nullable();
            $table->string('Pin', 50)->nullable();
            $table->text('KetNoi')->nullable();
            $table->text('BaoMat')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CauHinhSP');
    }
};
