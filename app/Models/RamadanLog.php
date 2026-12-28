<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RamadanLog extends Model
{
    use HasFactory;

    protected $table = 'ramadan_logs';

    protected $fillable = [
        'student_id',
        'date',
        'is_fasting',
        'is_exempt',
        'exempt_reason',
        'prayers',       // Disimpan sebagai array/json boolean
        'prayer_modes',  // Disimpan sebagai array/json {subuh: 'jamaah'|'sendiri'|null, ...}
        'sunnah_deeds',  // Disimpan sebagai array/json
        'good_deeds',    // Disimpan sebagai array/json kebaikan harian
        'school_activities', // Disimpan sebagai array/json kegiatan sekolah
        'tadarus_surah',
        'tadarus_ayah',
        'murojaah_surah',
        
        // [TAMBAHAN PENTING] Kolom Khusus Jumat
        'friday_khotib',
        'friday_summary',

        // [TAMBAHAN PENTING] Kolom Penilaian Guru
        'teacher_id',
        'teacher_score',
        'teacher_note',
        'teacher_verified_at',

        // === [FIX] TAMBAHKAN INI AGAR DATA KULTUM TERSIMPAN ===
        'kultum_penceramah',
        'kultum_summary',

        // Tanda Tangan & Catatan Orang Tua
        'parent_name',
        'parent_note',
        'parent_signature',
        'parent_signed_at',
    ];

    /**
     * Casting kolom JSON ke array secara otomatis.
     */
    protected $casts = [
        'is_fasting' => 'boolean',
        'is_exempt' => 'boolean',
        'prayers' => 'array',
        'prayer_modes' => 'array',
        'sunnah_deeds' => 'array',
        'good_deeds' => 'array',
        'school_activities' => 'array',
        'date' => 'date',
        'teacher_verified_at' => 'datetime',
        'parent_signed_at' => 'datetime',
    ];

    /**
     * Relasi ke model Student.
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Relasi ke Guru (Penilai)
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id'); 
    }
}