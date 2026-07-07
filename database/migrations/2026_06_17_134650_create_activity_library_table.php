<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_library', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->default('📋');
            $table->string('category');
            $table->integer('duration');
            $table->boolean('is_custom')->default(false);
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_library');
    }
};
