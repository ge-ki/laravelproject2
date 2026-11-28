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
        Schema::create('addpackages', function (Blueprint $table) {
            $table->id();
            $table->string('packagename');
            $table->string('packagedescription');
            $table->string('packageamount');
            $table->string('packageduration');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addpackages');
    }
};
