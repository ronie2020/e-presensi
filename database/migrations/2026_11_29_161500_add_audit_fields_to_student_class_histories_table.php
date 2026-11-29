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
        Schema::table('student_class_histories', function (Blueprint $table) {
            if (!Schema::hasColumn('student_class_histories', 'from_class_id')) {
                $table->foreignId('from_class_id')->nullable()->after('student_id')->constrained('classes')->onDelete('set null');
            }
            if (!Schema::hasColumn('student_class_histories', 'action_type')) {
                $table->string('action_type', 30)->default('promote')->after('academic_year')->index();
            }
            if (!Schema::hasColumn('student_class_histories', 'processed_by')) {
                $table->foreignId('processed_by')->nullable()->after('action_type')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('student_class_histories', 'notes')) {
                $table->string('notes')->nullable()->after('processed_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_class_histories', function (Blueprint $table) {
            if (Schema::hasColumn('student_class_histories', 'notes')) {
                $table->dropColumn('notes');
            }
            if (Schema::hasColumn('student_class_histories', 'processed_by')) {
                $table->dropForeign(['processed_by']);
                $table->dropColumn('processed_by');
            }
            if (Schema::hasColumn('student_class_histories', 'action_type')) {
                $table->dropColumn('action_type');
            }
            if (Schema::hasColumn('student_class_histories', 'from_class_id')) {
                $table->dropForeign(['from_class_id']);
                $table->dropColumn('from_class_id');
            }
        });
    }
};
