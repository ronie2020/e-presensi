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
        Schema::table('learning_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('learning_schedules', 'bell_category')) {
                $table->string('bell_category', 20)->default('regular')->after('id')->index();
            }
            if (!Schema::hasColumn('learning_schedules', 'special_date')) {
                $table->date('special_date')->nullable()->after('day_type')->index();
            }
            if (!Schema::hasColumn('learning_schedules', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('repeat_count')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('learning_schedules', function (Blueprint $table) {
            if (Schema::hasColumn('learning_schedules', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('learning_schedules', 'special_date')) {
                $table->dropColumn('special_date');
            }
            if (Schema::hasColumn('learning_schedules', 'bell_category')) {
                $table->dropColumn('bell_category');
            }
        });
    }
};
