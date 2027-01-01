<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_konsol', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tipe', 50)->unique();
            $table->integer('tarif_per_jam');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipe_konsol');
    }
};
