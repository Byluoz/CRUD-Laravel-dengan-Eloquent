<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pinjam', function (Blueprint $table) {
            $table->increments('id_pinjam');

            $table->unsignedInteger('id_siswa');
            $table->unsignedInteger('id_petugas');

            $table->dateTime('waktu_pinjam');

            $table->timestamps();
            $table->softDeletes();

            // FK ke tbl_siswa
            $table->foreign('id_siswa')
                  ->references('idsiswa')
                  ->on('tbl_siswa')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');

            // FK ke tbl_petugas
            $table->foreign('id_petugas')
                  ->references('id_petugas')
                  ->on('tbl_petugas')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjam');
    }
};
