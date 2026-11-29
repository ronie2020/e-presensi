<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\StudentClassHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PromotionController extends Controller
{
    /**
     * Menampilkan Halaman Kenaikan Kelas & Mutasi
     */
    public function index(Request $request)
    {
        // Ambil semua kelas untuk dropdown
        $classes = SchoolClass::orderBy('name', 'asc')->get();
        
        $students = [];
        
        if ($request->has('from_class_id') && $request->from_class_id != '') {
            $fromClassId = $request->from_class_id;
            
            $query = Student::with('schoolClass')->where(function($q) {
                // Pastikan tidak memanggil siswa yang sudah lulus
                $q->where('status', '!=', 'graduated')
                  ->orWhereNull('status');
            });

            // LOGIKA BARU: Jika memilih "Semua Tingkat" (Contoh: level_7)
            if (str_starts_with($fromClassId, 'level_')) {
                $level = substr($fromClassId, 6); // Ambil angka tingkatnya, misal "7"
                // Cari ID semua kelas yang namanya berawalan "7" (7A, 7B, 7C, dst)
                $levelClassIds = SchoolClass::where('name', 'like', $level . '%')->pluck('id');
                $query->whereIn('class_id', $levelClassIds);
            } else {
                // Jika memilih 1 kelas spesifik
                $query->where('class_id', $fromClassId);
            }

            $students = $query->orderBy('name', 'asc')->get();
        }

        $tab = $request->input('tab', 'process') === 'history' ? 'history' : 'process';

        $historyQuery = StudentClassHistory::with(['student', 'schoolClass', 'fromClass', 'processor']);

        if ($request->filled('history_year')) {
            $historyQuery->where('academic_year', $request->history_year);
        }

        if ($request->filled('history_action') && Schema::hasColumn('student_class_histories', 'action_type')) {
            $historyQuery->where('action_type', $request->history_action);
        }

        if ($request->filled('history_search')) {
            $search = $request->history_search;
            $historyQuery->where(function ($q) use ($search) {
                $q->whereHas('student', function ($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                       ->orWhere('nis', 'like', "%{$search}%")
                       ->orWhere('nisn', 'like', "%{$search}%");
                })->orWhereHas('processor', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                });
            });
        }

        $histories = $historyQuery->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->appends($request->query());
        $historyYears = StudentClassHistory::select('academic_year')->distinct()->orderByDesc('academic_year')->pluck('academic_year');
        $historyTotal = StudentClassHistory::count();

        return view('promotions.index', compact('classes', 'students', 'tab', 'histories', 'historyYears', 'historyTotal'));
    }

    /**
     * Proses Kenaikan Kelas atau Kelulusan Massal
     */
    public function process(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'from_class_id' => 'required',
            'student_ids'   => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'academic_year' => ['required', 'string', 'regex:/^\d{4}\/\d{4}$/'], 
            'target_action' => [
                'required',
                function ($attribute, $value, $fail) {
                    // Valid jika tujuannya alumni atau fitur acak (roll_X)
                    if ($value === 'alumni' || str_starts_with($value, 'roll_')) {
                        return;
                    }
                    // Jika bukan keduanya, pastikan ID kelas tujuan ada
                    if (!SchoolClass::where('id', $value)->exists()) {
                        $fail('Tujuan pemindahan kelas tidak valid atau tidak ditemukan.');
                    }
                },
            ],
        ], [
            'student_ids.required'   => 'Pilih minimal satu siswa yang akan diproses.',
            'target_action.required' => 'Pilih kelas tujuan atau kelulusan.',
            'academic_year.required' => 'Tahun ajaran wajib diisi.',
            'academic_year.regex'    => 'Format Tahun Ajaran tidak valid (Gunakan format: 2024/2025).'
        ]);

        $studentIds = $request->student_ids;
        $count = count($studentIds);
        $hasAuditColumns = Schema::hasColumn('student_class_histories', 'from_class_id');

        // Menggunakan Database Transaction
        DB::beginTransaction();
        try {
            // Ambil snapshot siswa & kelas asal SEBELUM di-update
            $selectedStudents = Student::with('schoolClass')->whereIn('id', $studentIds)->get();
            $now = now()->toDateTimeString();
            $processorId = auth()->id();
            $historyData = [];

            // ==========================================
            // LOGIKA 1: PROSES KELULUSAN / ALUMNI
            // ==========================================
            if ($request->target_action === 'alumni') {
                
                Student::whereIn('id', $studentIds)->update([
                    'status'         => 'graduated',
                    'class_id'       => null, 
                    'graduated_date' => now()
                ]);
                
                foreach ($selectedStudents as $student) {
                    $row = [
                        'student_id'    => $student->id,
                        'class_id'      => null, // Alumni tidak punya kelas aktif lagi
                        'academic_year' => $request->academic_year,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ];
                    if ($hasAuditColumns) {
                        $fromName = $student->schoolClass->name ?? '-';
                        $row['from_class_id'] = $student->class_id;
                        $row['action_type']   = 'graduate';
                        $row['processed_by']  = $processorId;
                        $row['notes']         = "Lulus / Alumni dari Kelas {$fromName}";
                    }
                    $historyData[] = $row;
                }
                StudentClassHistory::insert($historyData);
                $message = "Berhasil! {$count} Siswa telah diluluskan dan menjadi alumni.";
                
            } 
            // ==========================================
            // LOGIKA 2: ROLLING/ACAK TINGKAT MASSAL
            // ==========================================
            elseif (str_starts_with($request->target_action, 'roll_')) {
                
                $level = substr($request->target_action, 5); // misal "8"
                $targetClasses = SchoolClass::where('name', 'like', $level . '%')->orderBy('name')->get();

                if ($targetClasses->isEmpty()) {
                    DB::rollBack();
                    return back()->with('error', "Gagal! Kelas tujuan untuk tingkat {$level} tidak ditemukan (Belum ada kelas 8A, 8B, dst di master data).");
                }

                // Pisahkan berdasarkan Gender
                $males = $selectedStudents->where('gender', 'L')->values();
                $females = $selectedStudents->where('gender', 'P')->values();

                // Siapkan Keranjang Kelas
                $classBuckets = [];
                for ($i = 0; $i < $targetClasses->count(); $i++) {
                    $classBuckets[] = collect();
                }

                // Bagikan Laki-laki secara Round-Robin
                $idx = 0;
                foreach ($males as $m) {
                    $classBuckets[$idx]->push($m);
                    $idx = ($idx + 1) % $targetClasses->count();
                }

                // Bagikan Perempuan secara Round-Robin
                $idx = 0;
                foreach ($females as $f) {
                    $classBuckets[$idx]->push($f);
                    $idx = ($idx + 1) % $targetClasses->count();
                }

                // Simpan ke Database
                foreach ($classBuckets as $i => $bucket) {
                    $targetClass = $targetClasses[$i];
                    $bucketStudentIds = $bucket->pluck('id')->toArray();

                    if (!empty($bucketStudentIds)) {
                        // Update Kelas Siswa
                        Student::whereIn('id', $bucketStudentIds)->update([
                            'class_id' => $targetClass->id,
                            'status'   => 'active'
                        ]);

                        // Catat ke History
                        foreach ($bucket as $student) {
                            $row = [
                                'student_id'    => $student->id,
                                'class_id'      => $targetClass->id,
                                'academic_year' => $request->academic_year,
                                'created_at'    => $now,
                                'updated_at'    => $now,
                            ];
                            if ($hasAuditColumns) {
                                $fromName = $student->schoolClass->name ?? '-';
                                $row['from_class_id'] = $student->class_id;
                                $row['action_type']   = 'rolling';
                                $row['processed_by']  = $processorId;
                                $row['notes']         = "Rolling Tingkat {$level}: {$fromName} -> {$targetClass->name}";
                            }
                            $historyData[] = $row;
                        }
                    }
                }
                
                StudentClassHistory::insert($historyData);
                $message = "Keajaiban Terjadi! {$count} Siswa berhasil diacak merata dan dipindahkan ke seluruh Kelas {$level}.";

            }
            // ==========================================
            // LOGIKA 3: NAIK KELAS / PINDAH 1 KELAS SPESIFIK
            // ==========================================
            else {
                $targetClass = SchoolClass::findOrFail($request->target_action);
                
                if ($request->from_class_id == $targetClass->id) {
                    DB::rollBack();
                    return back()->with('error', 'Kelas tujuan tidak boleh sama dengan kelas asal!');
                }

                Student::whereIn('id', $studentIds)->update([
                    'class_id' => $targetClass->id,
                    'status'   => 'active' 
                ]);

                foreach ($selectedStudents as $student) {
                    $row = [
                        'student_id'    => $student->id,
                        'class_id'      => $targetClass->id, 
                        'academic_year' => $request->academic_year,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ];
                    if ($hasAuditColumns) {
                        $fromName = $student->schoolClass->name ?? '-';
                        $row['from_class_id'] = $student->class_id;
                        $row['action_type']   = 'promote';
                        $row['processed_by']  = $processorId;
                        $row['notes']         = "Mutasi / Kenaikan Kelas: {$fromName} -> {$targetClass->name}";
                    }
                    $historyData[] = $row;
                }
                StudentClassHistory::insert($historyData);

                $message = "Berhasil! {$count} Siswa telah dipindahkan ke kelas {$targetClass->name}.";
            }

            DB::commit();
            return redirect()->route('promotions.index', ['from_class_id' => $request->from_class_id])
                             ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}