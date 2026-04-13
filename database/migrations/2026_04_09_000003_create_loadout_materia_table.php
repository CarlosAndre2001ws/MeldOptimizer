<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loadout_materia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gear_id')->constrained('loadout_gear')->cascadeOnDelete();
            $table->unsignedTinyInteger('position'); // 1-5
            $table->unsignedBigInteger('materia_id');
            $table->foreign('materia_id')->references('id')->on('materias');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loadout_materia');
    }
};
