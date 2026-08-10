<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_day1s', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->unique()->constrained('churches')->cascadeOnDelete();
            $table->unsignedInteger('holy_ghost')->default(0);
            $table->unsignedInteger('baptized')->default(0);
            $table->unsignedInteger('fs_enrolled')->default(0);
            $table->unsignedInteger('fs_day1')->default(0);
            $table->unsignedInteger('contact_24h')->default(0);
            $table->unsignedInteger('cell_day1')->default(0);
            $table->unsignedInteger('followup_day1')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_day1s');
    }
};
