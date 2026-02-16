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
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');
            $table->unsignedBigInteger('id_peminjaman');
            $table->date('tgl_kembali');
            $table->boolean('terlambat')->default(0);
            $table->timestamps();

            //FOREING KEY
            $table->foreign('id_peminjaman')
            ->references('id_peminjaman')
            ->on('peminjaman')
            ->onDelete('cascade');

            $table->unique('id_peminjaman');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
