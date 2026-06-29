<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_kuliah', function (Blueprint $table) {

            $table->id();

            $table->foreignId('jurusan_id')
                ->constrained('jurusan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('kode_mk',20)->unique();

            $table->string('nama_mata_kuliah',100);

            $table->unsignedTinyInteger('sks');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliah');
    }
};
