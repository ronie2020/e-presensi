<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ReportCardBatch;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentReportFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReportArchiveController extends Controller
{
    private function isGlobalManager($user): bool
    {
        return (bool) ($user && $user->hasAnyRole(['Superadmin', 'Admin', 'Kepala Sekolah']));
    }

    /**
     * Ambil daftar kelas yang boleh diakses oleh pengguna (Admin/Kepsek atau Wali Kelas).
     */
    private function resolveAccessibleClasses($user): Collection
    {
        if (!$user) {
            abort(403, 'Akses ditolak.');
        }

        if ($this->isGlobalManager($user)) {
            return SchoolClass::orderBy('name', 'asc')->get();
        }

        if ($user->hasRole('Wali Kelas')) {
            return SchoolClass::where('homeroom_teacher_id', $user->id)
                ->orderBy('name', 'asc')
                ->get();
        }

        $homeroomClasses = SchoolClass::where('homeroom_teacher_id', $user->id)
            ->orderBy('name', 'asc')
            ->get();

        if ($homeroomClasses->isEmpty()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin dan Wali Kelas.');
        }

        return $homeroomClasses;
    }

    /**
     * Pastikan pengguna memiliki akses ke kelas target.
     */
    private function authorizeClassAccess($user, int $classId): SchoolClass
    {
        $accessible = $this->resolveAccessibleClasses($user);
        $class = $accessible->firstWhere('id', $classId);

        if (!$class) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengelola arsip rapor kelas ini.');
        }

        return $class;
    }

    /**
     * Standarisasi label semester ke 'Ganjil' atau 'Genap'.
     */
    private function normalizeSemester(?string $semester): string
    {
        $val = strtolower(trim((string) $semester));

        return in_array($val, ['2', 'genap'], true) ? 'Genap' : 'Ganjil';
    }

    /**
     * Deteksi apakah kelas merupakan tingkat VII / kelas 7 (disarankan memakai Cover Depan).
     */
    private function isGradeSevenClass(?SchoolClass $class): bool
    {
        return preg_match('/^(7|VII)\b/i', trim((string) optional($class)->name)) === 1;
    }

    /**
     * Bangun direktori penyimpanan privat per tahun ajaran, semester, dan kelas.
     */
    private function buildStorageDirectory(string $academicYear, string $semester, int $classId, string $folder): string
    {
        $yearSlug = Str::slug(str_replace(['/', '\\'], '-', $academicYear));

        return "report_archives/{$yearSlug}/" . strtolower($semester) . "/{$classId}/{$folder}";
    }

    /**
     * Halaman utama Arsip Rapor Digital (Wali Kelas & Admin).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $accessibleClasses = $this->resolveAccessibleClasses($user);

        if ($accessibleClasses->isEmpty()) {
            $message = $user->hasAnyRole(['Superadmin', 'Admin', 'Kepala Sekolah'])
                ? 'Data kelas belum tersedia. Silakan buat data kelas terlebih dahulu.'
                : 'Anda belum ditugaskan sebagai Wali Kelas untuk kelas mana pun.';

            return redirect()->route('dashboard')->with('error', $message);
        }

        $activeYearModel = AcademicYear::active();
        $defaultYear = $activeYearModel->name ?? '2026/2027';
        $defaultSemester = $this->normalizeSemester($activeYearModel->semester ?? 'Ganjil');

        $academicYears = AcademicYear::select('name')
            ->distinct()
            ->orderBy('name', 'desc')
            ->pluck('name');

        foreach ([$defaultYear, '2026/2027'] as $mustHaveYear) {
            if ($mustHaveYear && !$academicYears->contains($mustHaveYear)) {
                $academicYears->prepend($mustHaveYear);
            }
        }
        $academicYears = $academicYears->unique()->sortDesc()->values();

        $selectedYear = trim((string) $request->input('academic_year', $defaultYear));
        if ($selectedYear === '') {
            $selectedYear = $defaultYear;
        }
        if (!$academicYears->contains($selectedYear)) {
            $academicYears->prepend($selectedYear);
            $academicYears = $academicYears->unique()->sortDesc()->values();
        }

        $selectedSemester = $this->normalizeSemester($request->input('semester', $defaultSemester));

        $requestedClassId = (int) $request->input('class_id');
        $selectedClass = $requestedClassId > 0
            ? $accessibleClasses->firstWhere('id', $requestedClassId)
            : null;
        if (!$selectedClass) {
            $selectedClass = $accessibleClasses->first();
        }

        $batch = ReportCardBatch::with('legerUploader')
            ->where('class_id', $selectedClass->id)
            ->where('academic_year', $selectedYear)
            ->where('semester', $selectedSemester)
            ->first();

        $students = Student::where('class_id', $selectedClass->id)
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();

        $filesByStudent = StudentReportFile::with('uploader')
            ->where('class_id', $selectedClass->id)
            ->where('academic_year', $selectedYear)
            ->where('semester', $selectedSemester)
            ->get()
            ->keyBy('student_id');

        $studentsJson = $students->map(function (Student $student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'nis' => $student->nis ?? '',
                'student_id' => $student->student_id ?? '',
            ];
        })->values();

        $uploadedReportCount = $students->filter(function (Student $student) use ($filesByStudent) {
            $file = $filesByStudent->get($student->id);

            return $file && !empty($file->report_path);
        })->count();

        $uploadedCoverCount = $students->filter(function (Student $student) use ($filesByStudent) {
            $file = $filesByStudent->get($student->id);

            return $file && !empty($file->cover_path);
        })->count();

        $isGradeSeven = $this->isGradeSevenClass($selectedClass);
        $isReleasedNow = $batch ? $batch->isReleasedNow() : false;
        $canManageAllClasses = $this->isGlobalManager($user);

        return view('report_archives.index', [
            'accessibleClasses' => $accessibleClasses,
            'selectedClass' => $selectedClass,
            'academicYears' => $academicYears,
            'selectedYear' => $selectedYear,
            'selectedSemester' => $selectedSemester,
            'batch' => $batch,
            'students' => $students,
            'studentsJson' => $studentsJson,
            'filesByStudent' => $filesByStudent,
            'uploadedReportCount' => $uploadedReportCount,
            'uploadedCoverCount' => $uploadedCoverCount,
            'isGradeSeven' => $isGradeSeven,
            'isReleasedNow' => $isReleasedNow,
            'canManageAllClasses' => $canManageAllClasses,
        ]);
    }

    /**
     * Simpan pengaturan publikasi / jadwal pembagian rapor ke siswa.
     */
    public function updateRelease(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|string|max:20',
            'is_published' => 'nullable|boolean',
            'release_at' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
            'scope' => 'nullable|in:class,all',
        ]);

        $user = Auth::user();
        $classId = (int) $validated['class_id'];
        $scope = $validated['scope'] ?? 'class';

        $semester = $this->normalizeSemester($validated['semester']);
        $academicYear = trim($validated['academic_year']);
        $releaseAt = !empty($validated['release_at'])
            ? Carbon::parse($validated['release_at'], config('app.timezone'))
            : null;
        $isPublished = $request->boolean('is_published');
        $notes = $validated['notes'] ?? null;

        if ($scope === 'all') {
            if (!$this->isGlobalManager($user)) {
                abort(403, 'Hanya Admin atau Kepala Sekolah yang dapat menerapkan pengaturan ke seluruh kelas.');
            }

            $allClassIds = SchoolClass::pluck('id');
            foreach ($allClassIds as $targetClassId) {
                ReportCardBatch::updateOrCreate(
                    [
                        'class_id' => $targetClassId,
                        'academic_year' => $academicYear,
                        'semester' => $semester,
                    ],
                    [
                        'is_published' => $isPublished,
                        'release_at' => $releaseAt,
                        'notes' => $notes,
                    ]
                );
            }

            return redirect()->route('report-archives.index', [
                'class_id' => $classId,
                'academic_year' => $academicYear,
                'semester' => $semester,
            ])->with('success', 'Pengaturan jadwal pembagian rapor berhasil diterapkan ke seluruh kelas (' . $allClassIds->count() . ' kelas).');
        }

        $this->authorizeClassAccess($user, $classId);

        ReportCardBatch::updateOrCreate(
            [
                'class_id' => $classId,
                'academic_year' => $academicYear,
                'semester' => $semester,
            ],
            [
                'is_published' => $isPublished,
                'release_at' => $releaseAt,
                'notes' => $notes,
            ]
        );

        return redirect()->route('report-archives.index', [
            'class_id' => $classId,
            'academic_year' => $academicYear,
            'semester' => $semester,
        ])->with('success', 'Pengaturan jadwal pembagian rapor berhasil disimpan.');
    }

    /**
     * Upload / ganti file leger kelas (hanya Admin & Wali Kelas).
     */
    public function uploadLeger(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|string|max:20',
            'leger_file' => 'required|file|mimes:pdf,xlsx,xls,csv|max:20480',
        ]);

        $user = Auth::user();
        $classId = (int) $validated['class_id'];
        $this->authorizeClassAccess($user, $classId);

        $academicYear = trim($validated['academic_year']);
        $semester = $this->normalizeSemester($validated['semester']);

        $batch = ReportCardBatch::firstOrCreate([
            'class_id' => $classId,
            'academic_year' => $academicYear,
            'semester' => $semester,
        ]);

        if ($batch->leger_path && Storage::disk('local')->exists($batch->leger_path)) {
            Storage::disk('local')->delete($batch->leger_path);
        }

        $uploadedFile = $request->file('leger_file');
        $dir = $this->buildStorageDirectory($academicYear, $semester, $classId, 'leger');
        $storedPath = $uploadedFile->store($dir, 'local');

        $batch->update([
            'leger_path' => $storedPath,
            'leger_original_name' => $uploadedFile->getClientOriginalName(),
            'leger_uploaded_by' => $user->id,
            'leger_uploaded_at' => now(),
        ]);

        return redirect()->route('report-archives.index', [
            'class_id' => $classId,
            'academic_year' => $academicYear,
            'semester' => $semester,
        ])->with('success', 'File leger kelas berhasil disimpan ke arsip privat.');
    }

    /**
     * Unduh file leger kelas (hanya Admin & Wali Kelas).
     */
    public function downloadLeger(ReportCardBatch $batch)
    {
        $this->authorizeClassAccess(Auth::user(), (int) $batch->class_id);

        if (empty($batch->leger_path) || !Storage::disk('local')->exists($batch->leger_path)) {
            abort(404, 'File leger tidak ditemukan.');
        }

        $filename = $batch->leger_original_name ?: basename($batch->leger_path);

        return Storage::disk('local')->download($batch->leger_path, $filename);
    }

    /**
     * Hapus file leger kelas.
     */
    public function deleteLeger(ReportCardBatch $batch)
    {
        $this->authorizeClassAccess(Auth::user(), (int) $batch->class_id);

        if ($batch->leger_path && Storage::disk('local')->exists($batch->leger_path)) {
            Storage::disk('local')->delete($batch->leger_path);
        }

        $batch->update([
            'leger_path' => null,
            'leger_original_name' => null,
            'leger_uploaded_by' => null,
            'leger_uploaded_at' => null,
        ]);

        return redirect()->route('report-archives.index', [
            'class_id' => $batch->class_id,
            'academic_year' => $batch->academic_year,
            'semester' => $batch->semester,
        ])->with('success', 'File leger kelas berhasil dihapus.');
    }

    /**
     * Upload / ganti PDF rapor atau cover depan per siswa (satuan maupun dari auto-split).
     */
    public function uploadStudentFile(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'student_id' => 'required|integer|exists:students,id',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|string|max:20',
            'doc_type' => 'required|in:report,cover',
            'file' => 'required|file|mimes:pdf|max:15360',
            'page_count' => 'nullable|integer|min:1|max:50',
        ]);

        $user = Auth::user();
        $classId = (int) $validated['class_id'];
        $this->authorizeClassAccess($user, $classId);

        $student = Student::where('id', (int) $validated['student_id'])
            ->where('class_id', $classId)
            ->firstOrFail();

        $academicYear = trim($validated['academic_year']);
        $semester = $this->normalizeSemester($validated['semester']);
        $docType = $validated['doc_type'];

        $batch = ReportCardBatch::firstOrCreate([
            'class_id' => $classId,
            'academic_year' => $academicYear,
            'semester' => $semester,
        ]);

        $record = StudentReportFile::firstOrNew([
            'student_id' => $student->id,
            'academic_year' => $academicYear,
            'semester' => $semester,
        ]);

        $record->batch_id = $batch->id;
        $record->class_id = $classId;
        $record->uploaded_by = $user->id;

        $uploadedFile = $request->file('file');
        $dir = $this->buildStorageDirectory($academicYear, $semester, $classId, $docType);
        $storedPath = $uploadedFile->store($dir, 'local');

        if ($docType === 'report') {
            if ($record->report_path && Storage::disk('local')->exists($record->report_path)) {
                Storage::disk('local')->delete($record->report_path);
            }
            $record->report_path = $storedPath;
            $record->report_original_name = $uploadedFile->getClientOriginalName();
            $record->report_page_count = $validated['page_count'] ?? $record->report_page_count;
        } else {
            if ($record->cover_path && Storage::disk('local')->exists($record->cover_path)) {
                Storage::disk('local')->delete($record->cover_path);
            }
            $record->cover_path = $storedPath;
            $record->cover_original_name = $uploadedFile->getClientOriginalName();
        }

        $record->save();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'file_id' => $record->id,
                'student_id' => $student->id,
                'doc_type' => $docType,
                'original_name' => $docType === 'report' ? $record->report_original_name : $record->cover_original_name,
                'preview_url' => route('report-archives.student-file.preview', ['file' => $record->id, 'type' => $docType]),
                'download_url' => route('report-archives.student-file.preview', ['file' => $record->id, 'type' => $docType, 'download' => 1]),
            ]);
        }

        $docLabel = $docType === 'report' ? 'PDF Rapor' : 'Cover Depan';

        return redirect()->route('report-archives.index', [
            'class_id' => $classId,
            'academic_year' => $academicYear,
            'semester' => $semester,
        ])->with('success', "{$docLabel} untuk {$student->name} berhasil disimpan.");
    }

    /**
     * Preview atau unduh file PDF rapor/cover untuk Admin & Wali Kelas.
     */
    public function previewAdminFile(Request $request, StudentReportFile $file, string $type)
    {
        if (!in_array($type, ['report', 'cover'], true)) {
            abort(404);
        }

        $user = Auth::user();
        $studentCurrentClassId = (int) optional($file->student)->class_id;

        if (!$this->isGlobalManager($user) && !$user->hasRole('TU')) {
            $accessible = $this->resolveAccessibleClasses($user);
            $hasAccess = $accessible->contains('id', (int) $file->class_id)
                || ($studentCurrentClassId > 0 && $accessible->contains('id', $studentCurrentClassId));

            if (!$hasAccess) {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat arsip rapor siswa ini.');
            }
        }

        $path = $type === 'report' ? $file->report_path : $file->cover_path;
        $originalName = $type === 'report' ? $file->report_original_name : $file->cover_original_name;

        if (empty($path) || !Storage::disk('local')->exists($path)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        $downloadName = $originalName ?: ($type . '-' . $file->student_id . '.pdf');

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($path, $downloadName);
        }

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . addslashes($downloadName) . '"',
        ]);
    }

    /**
     * Hapus file PDF rapor atau cover depan siswa.
     */
    public function deleteStudentFile(StudentReportFile $file, string $type)
    {
        if (!in_array($type, ['report', 'cover'], true)) {
            abort(404);
        }

        $this->authorizeClassAccess(Auth::user(), (int) $file->class_id);

        $classId = $file->class_id;
        $academicYear = $file->academic_year;
        $semester = $file->semester;

        if ($type === 'report') {
            if ($file->report_path && Storage::disk('local')->exists($file->report_path)) {
                Storage::disk('local')->delete($file->report_path);
            }
            $file->report_path = null;
            $file->report_original_name = null;
            $file->report_page_count = null;
        } else {
            if ($file->cover_path && Storage::disk('local')->exists($file->cover_path)) {
                Storage::disk('local')->delete($file->cover_path);
            }
            $file->cover_path = null;
            $file->cover_original_name = null;
        }

        if (empty($file->report_path) && empty($file->cover_path)) {
            $file->delete();
        } else {
            $file->save();
        }

        $docLabel = $type === 'report' ? 'PDF Rapor' : 'Cover Depan';

        return redirect()->route('report-archives.index', [
            'class_id' => $classId,
            'academic_year' => $academicYear,
            'semester' => $semester,
        ])->with('success', "{$docLabel} berhasil dihapus.");
    }

    /**
     * Akses / unduh PDF rapor atau cover depan oleh siswa pemiliknya di Portal Siswa.
     */
    public function studentDownload(Request $request, StudentReportFile $file, string $type)
    {
        if (!in_array($type, ['report', 'cover'], true)) {
            abort(404);
        }

        if (!Auth::guard('student')->check() || (int) Auth::guard('student')->id() !== (int) $file->student_id) {
            abort(403, 'Akses ditolak. Silakan login terlebih dahulu sebagai siswa pemilik rapor.');
        }

        $file->loadMissing('batch', 'student');

        if (!$file->isAccessibleByStudent()) {
            abort(403, 'Rapor belum dibuka untuk diakses siswa.');
        }

        $path = $type === 'report' ? $file->report_path : $file->cover_path;
        $originalName = $type === 'report' ? $file->report_original_name : $file->cover_original_name;

        if (empty($path) || !Storage::disk('local')->exists($path)) {
            abort(404, 'File PDF rapor tidak ditemukan.');
        }

        $studentSlug = Str::slug(optional($file->student)->name ?: 'siswa');
        $yearSlug = str_replace(['/', '\\'], '-', $file->academic_year);
        $fallbackName = ($type === 'cover' ? 'cover-rapor-' : 'rapor-') . "{$studentSlug}-{$yearSlug}-{$file->semester}.pdf";
        $downloadName = $originalName ?: $fallbackName;

        // Siswa hanya diizinkan melihat pratinjau (inline view), tidak diperbolehkan mengunduh file PDF.
        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . addslashes($downloadName) . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
