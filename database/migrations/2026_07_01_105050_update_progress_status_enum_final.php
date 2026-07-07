<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE progress MODIFY status ENUM('planned', 'in_progress', 'pending', 'completed') DEFAULT 'planned'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE progress MODIFY status ENUM('planned', 'pending', 'completed') DEFAULT 'planned'");
    }
};
