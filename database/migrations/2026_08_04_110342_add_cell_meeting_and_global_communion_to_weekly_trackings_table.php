<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up(): void
{
    Schema::table('weekly_trackings', function (Blueprint $table) {
        $table->boolean('cell_meeting')->nullable()->after('wednesday');
        $table->boolean('global_communion')->nullable()->after('foundation');
    });
}

public function down(): void
{
    Schema::table('weekly_trackings', function (Blueprint $table) {
        $table->dropColumn(['cell_meeting', 'global_communion']);
    });
}
};
