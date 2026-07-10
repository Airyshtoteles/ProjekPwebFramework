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
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key', 100)->unique();
            $table->text('setting_value')->nullable();
            $table->enum('setting_type', ['text', 'textarea', 'image', 'number', 'boolean', 'color', 'json'])->default('text');
            $table->string('setting_group', 50)->default('umum');
            $table->string('label', 150);
            $table->string('deskripsi', 255)->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();

            $table->index('setting_group');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengaturan');
    }
};
