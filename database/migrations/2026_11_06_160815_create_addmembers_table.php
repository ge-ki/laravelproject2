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
        Schema::create('addmembers', function (Blueprint $table) {
            $table->id();
                 $table->id('package_id');

                  $table->string('memberfirstname');
            $table->string('memberlastname');
            $table->string('membermobile');
            $table->string('memberage');
            $table->string('experiencepackage');
            $table->string('membertrainer');
            $table->string('username');
            $table->string('password');
             $table->string('profilepicture');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addmembers');
    }
};
