<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_name',
        'schedule_type',
        'day_name',
        'special_date',
        'target_type',
        'target_value',
        'start_in',
        'end_in',
        'start_out',
        'end_out',
        'is_active',
    ];

    protected $casts = [
        'special_date' => 'date',
        'is_active'    => 'boolean',
    ];

    /**
     * Relasi opsional jika target_type === 'class'
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'target_value');
    }
}
