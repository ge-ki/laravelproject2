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
    Schema::table('addtrainers', function (Blueprint $table) {
        // Preserve access for trainers already created by the admin.
        $table->boolean('is_approved')->default(true);
    });
}

public function down(): void
{
    Schema::table('addtrainers', function (Blueprint $table) {
        $table->dropColumn('is_approved');
    });
}
};
