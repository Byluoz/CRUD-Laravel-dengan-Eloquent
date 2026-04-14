<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pinjamdetail', function (Blueprint $table) {
            $table->increments('id_pinjamdetail');

            $table->unsignedInteger('id_pinjam');
            $table->unsignedInteger('id_buku');

            $table->timestamps();
            $table->softDeletes();

            // FK ke tbl_pinjam
            $table->foreign('id_pinjam')
                  ->references('id_pinjam')
                  ->on('tbl_pinjam')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');

            // FK ke tbl_buku
            $table->foreign('id_buku')
                  ->references('id_buku')
                  ->on('tbl_buku')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjamdetail');
    }
};
