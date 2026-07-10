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
        Schema::create('slot_lapak', function (Blueprint $table) {
            $table->id();
            $table->string('kode_slot', 20)->unique();
            $table->string('lokasi_deskripsi', 255)->nullable();
            $table->string('ukuran', 50)->nullable();
            $table->decimal('harga_harian', 10, 2)->default(0);
            $table->decimal('harga_mingguan', 10, 2)->nullable();
            $table->decimal('harga_bulanan', 10, 2)->nullable();
            $table->foreignId('pedagang_id')->nullable()->constrained('pedagang')->onDelete('set null');
            $table->enum('status', ['tersedia', 'terisi', 'perbaikan', 'dipesan'])->default('tersedia');
            $table->text('fasilitas')->nullable();
            $table->string('foto_slot', 255)->nullable();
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
        Schema::dropIfExists('slot_lapak');
    }
};
