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
    Schema::create('halamans', function (Blueprint $table) {
        $table->id();
        $table->string('tentang');
        $table->text('deskripsi');
        $table->text('visi');
        $table->text('misi');
        $table->string('email');
        $table->string('phone');
        $table->string('lokasi');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halamans');
    }
};
