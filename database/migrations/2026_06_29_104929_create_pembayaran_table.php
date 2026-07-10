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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembayaran', 30)->unique();
            $table->foreignId('pedagang_id')->constrained('pedagang')->onDelete('restrict');
            $table->foreignId('slot_id')->constrained('slot_lapak')->onDelete('restrict');
            $table->enum('periode_tipe', ['harian', 'mingguan', 'bulanan'])->default('harian');
            $table->date('tanggal_bayar');
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->decimal('jumlah_bayar', 10, 2);
            $table->enum('metode_bayar', ['tunai', 'transfer'])->default('tunai');
            $table->string('bukti_bayar', 255)->nullable();
            $table->enum('status', ['lunas', 'pending', 'gagal'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();

            $table->index('tanggal_bayar');
            $table->index('status');
            $table->index(['periode_mulai', 'periode_selesai']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};
