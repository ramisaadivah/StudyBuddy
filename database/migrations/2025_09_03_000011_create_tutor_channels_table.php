<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTutorChannelsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tutor_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->string('subject')->nullable();
            $table->timestamps();
        });

        // Optional: create a math field or pivot table for matching students to tutors
        // This depends on your app design; if you need a match table, create separately
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_channels');
    }
}
