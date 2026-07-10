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
    public function up()
    {
        Schema::create('pedagang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('nama_usaha', 150);
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_dagangan')->onDelete('set null');
            $table->text('deskripsi_usaha')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_whatsapp', 20)->nullable();
            $table->string('foto_usaha', 255)->nullable();
            $table->string('jam_buka', 50)->nullable();
            $table->string('hari_operasi', 100)->nullable();
            $table->enum('status', ['aktif', 'nonaktif', 'menunggu'])->default('menunggu');
            $table->date('tanggal_bergabung')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedagang');
    }
};
