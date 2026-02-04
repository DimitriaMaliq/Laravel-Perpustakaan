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
        Schema::create('tb_buku', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->increments('id_buku');
            $table->string('kode_buku');
            $table->string('judul');
            $table->integer('stok');

            $table->unsignedInteger('id_penerbit');
            // FK ke tbl_penerbit
            $table->foreign('id_penerbit')
                ->references('id_penerbit')
                ->on('tb_penerbit')
                ->onDelete('cascade');

            $table->unsignedInteger('id_penulis');
            // FK ke tbl_penulis
            $table->foreign('id_penulis')
                ->references('id_penulis')
                ->on('tb_penulis')
                ->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('tb_buku');
    }
};
