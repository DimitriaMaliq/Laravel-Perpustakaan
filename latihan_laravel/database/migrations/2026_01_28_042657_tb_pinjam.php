<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
          Schema::create('tb_pinjam', function (Blueprint $table){
            $table->increments('id_pinjam');
            $table->integer('id_siswa');
            $table->integer('id_petugas');
            $table->dateTime('waktu_pinjam');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_pinjam');
    }
};
