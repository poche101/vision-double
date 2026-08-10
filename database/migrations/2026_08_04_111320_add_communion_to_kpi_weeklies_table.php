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
    Schema::table('kpi_weeklies', function (Blueprint $table) {
        $table->json('communion')->nullable()->after('service');
    });
}

public function down(): void
{
    Schema::table('kpi_weeklies', function (Blueprint $table) {
        $table->dropColumn('communion');
    });
}
};
