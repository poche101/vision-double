<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follow_up_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('first_timer_id')->constrained('first_timers')->cascadeOnDelete();
            $table->foreignId('follow_up_officer_id')->constrained('follow_up_officers')->cascadeOnDelete();
            $table->unsignedTinyInteger('week')->nullable();
            $table->enum('method', ['call', 'whatsapp', 'home_visit', 'sms', 'other'])->default('call');
            $table->boolean('reached')->default(true);
            $table->text('notes')->nullable();
            $table->date('visited_at');
            $table->timestamps();
        });

        Schema::create('notifications_feed', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained('churches')->cascadeOnDelete();
            $table->foreignId('follow_up_officer_id')->nullable()->constrained('follow_up_officers')->cascadeOnDelete();
            $table->string('text');
            $table->boolean('read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications_feed');
        Schema::dropIfExists('follow_up_visits');
    }
};
