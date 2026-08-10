<?php
// database/migrations/xxxx_xx_xx_add_embedding_to_first_timers_and_churches_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('first_timers', function (Blueprint $table) {
            $table->json('embedding')->nullable();
        });

        Schema::table('churches', function (Blueprint $table) {
            $table->json('embedding')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('first_timers', function (Blueprint $table) {
            $table->dropColumn('embedding');
        });

        Schema::table('churches', function (Blueprint $table) {
            $table->dropColumn('embedding');
        });
    }
};