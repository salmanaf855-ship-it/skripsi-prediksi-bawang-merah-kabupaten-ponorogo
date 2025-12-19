<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prediksi', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->tinyInteger('bulan'); // 1–12
            $table->smallInteger('tahun'); // misalnya 2023
            $table->double('hasil_prediksi', 15, 2);
            $table->double('harga_aktual', 15, 2)->nullable();
            $table->double('error_mape', 5, 2)->nullable(); // misal 13.12%
            $table->date('tanggal_prediksi');
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediksi');
    }
};
