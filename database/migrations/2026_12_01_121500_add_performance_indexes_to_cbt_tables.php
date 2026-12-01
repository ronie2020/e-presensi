<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function hasIndexOnColumns(string $table, array $columns): bool
    {
        if (!Schema::hasTable($table)) {
            return true;
        }

        foreach (Schema::getIndexes($table) as $index) {
            $indexCols = $index['columns'] ?? [];
            if (array_slice($indexCols, 0, count($columns)) === $columns) {
                return true;
            }
        }

        return false;
    }

    public function up(): void
    {
        if (Schema::hasTable('cbt_student_answers') && !$this->hasIndexOnColumns('cbt_student_answers', ['cbt_student_exam_id', 'cbt_question_id'])) {
            Schema::table('cbt_student_answers', function (Blueprint $table) {
                $table->index(['cbt_student_exam_id', 'cbt_question_id'], 'cbt_ans_exam_q_idx');
            });
        }

        if (Schema::hasTable('cbt_student_exams') && !$this->hasIndexOnColumns('cbt_student_exams', ['cbt_exam_id', 'student_id', 'status'])) {
            Schema::table('cbt_student_exams', function (Blueprint $table) {
                $table->index(['cbt_exam_id', 'student_id', 'status'], 'cbt_stud_exam_lookup_idx');
            });
        }

        if (Schema::hasTable('cbt_messages') && !$this->hasIndexOnColumns('cbt_messages', ['cbt_exam_id', 'is_read'])) {
            Schema::table('cbt_messages', function (Blueprint $table) {
                $table->index(['cbt_exam_id', 'is_read'], 'cbt_msg_exam_read_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cbt_student_answers')) {
            Schema::table('cbt_student_answers', function (Blueprint $table) {
                if (collect(Schema::getIndexes('cbt_student_answers'))->contains('name', 'cbt_ans_exam_q_idx')) {
                    $table->dropIndex('cbt_ans_exam_q_idx');
                }
            });
        }

        if (Schema::hasTable('cbt_student_exams')) {
            Schema::table('cbt_student_exams', function (Blueprint $table) {
                if (collect(Schema::getIndexes('cbt_student_exams'))->contains('name', 'cbt_stud_exam_lookup_idx')) {
                    $table->dropIndex('cbt_stud_exam_lookup_idx');
                }
            });
        }

        if (Schema::hasTable('cbt_messages')) {
            Schema::table('cbt_messages', function (Blueprint $table) {
                if (collect(Schema::getIndexes('cbt_messages'))->contains('name', 'cbt_msg_exam_read_idx')) {
                    $table->dropIndex('cbt_msg_exam_read_idx');
                }
            });
        }
    }
};
