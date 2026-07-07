<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('progress', function (Blueprint $table) {
            $table->text('pre_notes')->nullable()->after('target_skill');
            $table->text('goals')->nullable()->after('pre_notes');
            $table->text('post_notes')->nullable()->after('rating');
            $table->text('what_worked')->nullable()->after('post_notes');
            $table->text('improvements')->nullable()->after('what_worked');
            $table->enum('status', ['pending', 'completed'])->default('pending')->after('improvements');
        });
    }

    public function down(): void
    {
        Schema::table('progress', function (Blueprint $table) {
            $table->dropColumn(['pre_notes', 'goals', 'post_notes', 'what_worked', 'improvements', 'status']);
        });
    }
};
