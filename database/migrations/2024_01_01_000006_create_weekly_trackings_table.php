<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekly_trackings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('first_timer_id')->constrained('first_timers')->cascadeOnDelete();
            $table->unsignedTinyInteger('week');
            $table->boolean('sunday')->nullable();
            $table->boolean('wednesday')->nullable();
            $table->boolean('foundation')->nullable();
            // Week-specific extra activity (Global Prayer, Cell, Communion, HSLHS Publicity, HSLHS, Soul Winning)
            $table->string('extra_key')->nullable();
            $table->boolean('extra_value')->nullable();
            $table->text('testimony')->nullable();
            $table->text('concern')->nullable();
            $table->timestamps();

            $table->unique(['first_timer_id', 'week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_trackings');
    }
};
