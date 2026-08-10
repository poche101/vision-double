<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('first_timers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained('churches')->cascadeOnDelete();
            $table->foreignId('follow_up_officer_id')->nullable()->constrained('follow_up_officers')->nullOnDelete();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->boolean('born_again')->default(false);
            $table->boolean('holy_ghost')->default(false);
            $table->boolean('baptized')->default(false);
            $table->boolean('foundation_enrolled')->default(false);
            $table->unsignedTinyInteger('week')->default(1);
            $table->unsignedTinyInteger('score')->default(0);
            $table->string('cell')->nullable();
            $table->boolean('visit_done')->default(false);
            $table->date('visit_date')->nullable();
            $table->text('visit_notes')->nullable();
            $table->text('prayer_request')->nullable();
            $table->boolean('prayer_prayed')->default(false);
            $table->date('service_date')->nullable();
            $table->string('service_day')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('first_timers');
    }
};
