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
        Schema::create('addattendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('member_id')
                ->constrained('addmembers')
                ->cascadeOnDelete();

            $table->date('attendance_date');
            $table->timestamps();

            $table->unique(['member_id', 'attendance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addattendances');
    }
};
