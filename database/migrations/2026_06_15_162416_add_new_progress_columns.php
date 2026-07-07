<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('progress', function (Blueprint $table) {
            // Add new columns
            if (!Schema::hasColumn('progress', 'status')) {
                $table->enum('status', ['planned', 'in_progress', 'completed'])->default('planned');
            }

            if (!Schema::hasColumn('progress', 'pre_notes')) {
                $table->text('pre_notes')->nullable();
            }

            if (!Schema::hasColumn('progress', 'goals')) {
                $table->text('goals')->nullable();
            }

            if (!Schema::hasColumn('progress', 'post_notes')) {
                $table->text('post_notes')->nullable();
            }

            if (!Schema::hasColumn('progress', 'what_worked')) {
                $table->text('what_worked')->nullable();
            }

            if (!Schema::hasColumn('progress', 'improvements')) {
                $table->text('improvements')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('progress', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'pre_notes',
                'goals',
                'post_notes',
                'what_worked',
                'improvements'
            ]);
        });
    }
};
