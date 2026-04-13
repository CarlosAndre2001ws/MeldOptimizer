<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loadouts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('server')->default('North-America');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loadouts');
    }
};
