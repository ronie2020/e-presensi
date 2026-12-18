<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentReportFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'student_id',
        'class_id',
        'academic_year',
        'semester',
        'report_path',
        'report_original_name',
        'report_page_count',
        'cover_path',
        'cover_original_name',
        'uploaded_by',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ReportCardBatch::class, 'batch_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Memastikan file rapor siswa hanya bisa diakses jika batch sudah dirilis.
     */
    public function isAccessibleByStudent(): bool
    {
        return $this->batch !== null && $this->batch->isReleasedNow();
    }
}
