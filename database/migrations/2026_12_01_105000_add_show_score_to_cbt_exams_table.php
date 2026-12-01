<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cbt_exams') && !Schema::hasColumn('cbt_exams', 'show_score')) {
            Schema::table('cbt_exams', function (Blueprint $table) {
                $table->boolean('show_score')->default(false)->after('is_active');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cbt_exams') && Schema::hasColumn('cbt_exams', 'show_score')) {
            Schema::table('cbt_exams', function (Blueprint $table) {
                $table->dropColumn('show_score');
            });
        }
    }
};
