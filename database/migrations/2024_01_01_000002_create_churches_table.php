<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('churches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->nullable()->constrained('groups')->nullOnDelete();
            $table->string('name');
            // Aggregate/denormalized stats, mirroring the prototype's church-level dashboard figures
            $table->unsignedInteger('first_timers_count')->default(0);
            $table->unsignedInteger('retained_count')->default(0);
            $table->unsignedTinyInteger('current_week')->default(1);
            $table->unsignedTinyInteger('completion_rate')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('churches');
    }
};
