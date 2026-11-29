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
    Schema::create('equipment', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')
              ->constrained('categories')
              ->cascadeOnDelete();
        $table->string('nama_alat');
        $table->text('deskripsi')->nullable();
        $table->unsignedInteger('jumlah')->default(0);
        $table->string('kondisi')->default('Baik');
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
