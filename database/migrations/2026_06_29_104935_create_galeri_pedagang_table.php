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
        Schema::create('galeri_pedagang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedagang_id')->constrained('pedagang')->onDelete('cascade');
            $table->string('judul', 150)->nullable();
            $table->string('file_foto', 255);
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(0);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            $table->index('urutan');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('galeri_pedagang');
    }
};
