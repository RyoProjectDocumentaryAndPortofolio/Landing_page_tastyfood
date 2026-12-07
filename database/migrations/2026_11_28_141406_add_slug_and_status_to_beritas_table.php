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
    Schema::table('beritas', function (Blueprint $table) {
        $table->string('slug')->nullable()->unique()->after('judul');
        $table->enum('status', ['draft', 'rilis'])->default('draft')->after('isi');
    });
}

public function down(): void
{
    Schema::table('beritas', function (Blueprint $table) {
        $table->dropColumn(['slug', 'status']);
    });
}
};
