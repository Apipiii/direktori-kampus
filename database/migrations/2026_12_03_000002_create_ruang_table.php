<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('ruang', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('kode_ruang')->unique();
            $table->string('nama_ruang', 120);
            $table->foreignId('gedung_id')->constrained('gedung')->cascadeOnDelete();
            $table->unsignedInteger('lantai');
            $table->unsignedInteger('kapasitas');
            $table->text('fasilitas')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ruang');
    }
};
