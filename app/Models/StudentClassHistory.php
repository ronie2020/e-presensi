<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentClassHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi ke kelas tujuan
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    // Relasi ke kelas asal
    public function fromClass()
    {
        return $this->belongsTo(SchoolClass::class, 'from_class_id');
    }

    // Relasi balik ke tabel students
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Relasi ke guru/admin yang memproses
    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}