<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportCardBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'academic_year',
        'semester',
        'leger_path',
        'leger_original_name',
        'leger_uploaded_by',
        'leger_uploaded_at',
        'is_published',
        'release_at',
        'notes',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'release_at' => 'datetime',
        'leger_uploaded_at' => 'datetime',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function legerUploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leger_uploaded_by');
    }

    public function studentFiles(): HasMany
    {
        return $this->hasMany(StudentReportFile::class, 'batch_id');
    }

    /**
     * Menentukan apakah rapor pada batch ini sudah boleh diakses oleh siswa.
     */
    public function isReleasedNow(): bool
    {
        return $this->is_published
            && (is_null($this->release_at) || now()->greaterThanOrEqualTo($this->release_at));
    }
}
