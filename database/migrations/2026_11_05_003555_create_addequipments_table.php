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
        Schema::create('addequipments', function (Blueprint $table) {
            $table->id();
            $table->string('equipmentname');
            $table->string('equipmentdescription');
            $table->string('equipmentprice');
             $table->string('equipmentunit');
            $table->string('equipmentpicture');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addequipments');
    }
};
