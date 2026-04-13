<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loadout_gear', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loadout_id')->constrained()->cascadeOnDelete();
            $table->string('slot'); // weapon, offhand, head, body, hands, legs, feet, earrings, necklace, bracelet, ring_l, ring_r
            $table->string('item_name')->nullable();
            $table->unsignedTinyInteger('regular_slots')->default(2); // slots com 100% de chance
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loadout_gear');
    }
};
