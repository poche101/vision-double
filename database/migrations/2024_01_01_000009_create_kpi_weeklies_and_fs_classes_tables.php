<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_weeklies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained('churches')->cascadeOnDelete();
            $table->unsignedTinyInteger('week');
            $table->unsignedTinyInteger('followup')->default(0);
            $table->unsignedTinyInteger('cell')->default(0);
            $table->unsignedTinyInteger('service')->default(0);
            $table->unsignedTinyInteger('evangelism')->default(0);
            $table->unsignedTinyInteger('partnership')->default(0);
            $table->timestamps();

            $table->unique(['church_id', 'week']);
        });

        Schema::create('fs_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained('churches')->cascadeOnDelete();
            $table->unsignedTinyInteger('class_number');
            $table->unsignedInteger('count')->default(0);
            $table->timestamps();

            $table->unique(['church_id', 'class_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fs_classes');
        Schema::dropIfExists('kpi_weeklies');
    }
};
