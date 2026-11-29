<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PpdbRegistrant extends Model
{
    use HasFactory;

    // Kolom-kolom yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = [
        'registration_number',
        'academic_year',
        'nisn',
        'nik',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'religion',
        'school_origin',
        'npsn_school_origin',

        // DATA ORANG TUA
        'father_name',
        'mother_name',
        'parent_phone',
        'parent_job',
        'parent_income',

        // DATA SISWA (FIX C1: student_phone ditambahkan)
        'student_phone',

        // DATA JALUR & NILAI
        'track',
        'average_grade',
        'distance_in_meters',

        // FIX BUG 6: Nilai detail per mapel (JSON) — sebelumnya tidak ada sama sekali
        'grades_detail',

        // DATA PRESTASI
        'achievement_type',
        'achievement_name',
        'achievement_level',
        'achievement_rank',
        'file_achievement',

        // FILE DOKUMEN
        'file_photo',
        'file_kk',
        'file_akta',
        'file_grades',
        'file_kip',

        // STATUS & ARSIP
        'status',
        'admin_note',
        'is_archived',
        'archived_at',
    ];

    // Casting tipe data agar otomatis sesuai format saat diambil
    protected $casts = [
        'birth_date'    => 'date',
        'average_grade' => 'decimal:2',
        'grades_detail' => 'array', // FIX BUG 6: Otomatis decode JSON ke array PHP
        'is_archived'   => 'boolean',
        'archived_at'   => 'datetime',
    ];

    /**
     * Format label tahun ajaran (contoh: "2026" -> "2026/2027")
     */
    public static function formatAcademicYear(?string $year): string
    {
        $year = trim((string) $year);
        if (preg_match('/^\d{4}\/\d{4}$/', $year)) {
            return $year;
        }
        if (preg_match('/^\d{4}$/', $year)) {
            return $year . '/' . ((int) $year + 1);
        }
        $start = (int) date('Y');
        return $start . '/' . ($start + 1);
    }

    /**
     * Ambil 4 digit tahun awal untuk prefix nomor registrasi (REG-2026-0001)
     */
    public static function extractStartYear(?string $academicYear): string
    {
        if (preg_match('/^(\d{4})/', trim((string) $academicYear), $m)) {
            return $m[1];
        }
        return date('Y');
    }

    /**
     * Hitung tahun ajaran berikutnya (misal "2026/2027" -> "2027/2028")
     */
    public static function nextAcademicYear(?string $academicYear): string
    {
        $start = (int) self::extractStartYear($academicYear);
        $next = $start + 1;
        return $next . '/' . ($next + 1);
    }

    /**
     * Ambil Tahun Ajaran PPDB yang sedang aktif
     */
    public static function getActiveAcademicYear(): string
    {
        if (Storage::exists('ppdb_settings.json')) {
            $settings = json_decode(Storage::get('ppdb_settings.json'), true);
            if (!empty($settings['active_academic_year'])) {
                return self::formatAcademicYear($settings['active_academic_year']);
            }
        }

        // Fallback: jika ada data yang belum diarsipkan, gunakan tahun ajaran terbaru yang aktif
        $activeRow = self::where('is_archived', false)
            ->orderByDesc('id')
            ->value('academic_year');

        if ($activeRow) {
            return self::formatAcademicYear($activeRow);
        }

        return self::formatAcademicYear(date('Y'));
    }

    /**
     * Simpan Tahun Ajaran PPDB aktif
     */
    public static function setActiveAcademicYear(string $academicYear): string
    {
        $formatted = self::formatAcademicYear($academicYear);
        $settings = [];
        if (Storage::exists('ppdb_settings.json')) {
            $settings = json_decode(Storage::get('ppdb_settings.json'), true) ?? [];
        }

        $settings['active_academic_year'] = $formatted;
        $settings['updated_at'] = now()->toDateTimeString();
        $settings['updated_by'] = auth()->user()->name ?? 'Admin';

        Storage::put('ppdb_settings.json', json_encode($settings, JSON_PRETTY_PRINT));

        return $formatted;
    }
}