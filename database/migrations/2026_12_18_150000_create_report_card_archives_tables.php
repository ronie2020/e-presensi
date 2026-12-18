<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_card_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->string('academic_year', 20);
            $table->string('semester', 20);
            $table->string('leger_path')->nullable();
            $table->string('leger_original_name')->nullable();
            $table->foreignId('leger_uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('leger_uploaded_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('release_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['class_id', 'academic_year', 'semester'], 'rcb_class_year_sem_uniq');
        });

        Schema::create('student_report_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->nullable()->constrained('report_card_batches')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->string('academic_year', 20);
            $table->string('semester', 20);
            $table->string('report_path')->nullable();
            $table->string('report_original_name')->nullable();
            $table->unsignedSmallInteger('report_page_count')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('cover_original_name')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'academic_year', 'semester'], 'srf_student_year_sem_uniq');
            $table->index(['class_id', 'academic_year', 'semester'], 'srf_class_year_sem_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_report_files');
        Schema::dropIfExists('report_card_batches');
    }
};
