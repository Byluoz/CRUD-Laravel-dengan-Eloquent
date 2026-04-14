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
    
    Schema::create('tbl_buku', function (Blueprint $table) {
    $table->increments('id_buku');
    $table->string('kode_buku');
    $table->string('judul');
    $table->integer('stok');

    
    $table->unsignedInteger('id_penulis');
    $table->unsignedInteger('id_penerbit');

    $table->timestamps();
    $table->softDeletes();

   
    $table->foreign('id_penulis')
          ->references('id_penulis')
          ->on('tbl_penulis')
          ->onUpdate('cascade')
          ->onDelete('restrict');

    
    $table->foreign('id_penerbit')
          ->references('id_penerbit')
          ->on('tbl_penerbit')
          ->onUpdate('cascade')
          ->onDelete('restrict');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_buku');
    }
};
