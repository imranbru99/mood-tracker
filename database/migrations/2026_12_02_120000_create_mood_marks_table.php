<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mood_marks', function (Blueprint $table) {
            $table->id();
            $table->string('mood');
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('at_hour')->default(0);
            $table->text('context')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mood_marks');
    }
};
