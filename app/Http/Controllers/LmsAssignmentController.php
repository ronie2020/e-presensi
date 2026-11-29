<?php

namespace App\Http\Controllers;

use App\Models\LmsAssignment;
use App\Models\LmsQuizQuestion;
use App\Models\LmsSubmission;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Traits\TeacherScopeTrait;

class LmsAssignmentController extends Controller
{
    use TeacherScopeTrait;
    public function index()
    {
        $user = Auth::user();

        // 1. LOGIKA GROUPING
        $subQuery = LmsAssignment::selectRaw('MIN(id) as id')
            ->groupBy('title', 'subject_id', 'deadline', 'created_at');

        if ($user->role !== 'admin') {
            $subQuery->where('teacher_id', $user->id);
        }

        // 2. Ambil Data
        $assignments = LmsAssignment::whereIn('id', $subQuery)
            ->with(['subject', 'schoolClass'])
            ->withCount('submissions')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // 3. Tambahkan info bulk & label akurat
        foreach ($assignments as $assignment) {
            $siblingsQuery = LmsAssignment::with('schoolClass')
                ->where('title', $assignment->title)
                ->where('created_at', $assignment->created_at)
                ->where('deadline', $assignment->deadline);
                
            if ($user->role !== 'admin') {
                $siblingsQuery->where('teacher_id', $user->id);
            }

            $siblings = $siblingsQuery->get();
            $siblingsCount = $siblings->count();
            
            // Hitung total pengumpulan global
            $allIds = $siblings->pluck('id');
            $globalSubmissions = LmsSubmission::whereIn('assignment_id', $allIds)->count();

            $assignment->is_bulk = $siblingsCount > 1;
            $assignment->total_classes = $siblingsCount;
            $assignment->global_submissions_count = $globalSubmissions;
            
            $classNames = $siblings->pluck('schoolClass.name')->filter()->values();
            $assignment->classes_list = $classNames->implode(', ');

            if ($assignment->is_bulk) {
                preg_match('/\d+/', $assignment->schoolClass->name ?? '', $matches);
                $grade = $matches[0] ?? ''; 
                $allGradeCount = $grade ? \App\Models\SchoolClass::where('name', 'like', $grade . '%')->count() : 0;

                if ($allGradeCount > 0 && $siblingsCount >= $allGradeCount) {
                    $assignment->target_badge_label = 'Semua Kelas ' . $grade . ' (' . $siblingsCount . ')';
                } elseif ($classNames->count() <= 3) {
                    $assignment->target_badge_label = $classNames->implode(', ') . ' (' . $siblingsCount . ' Kelas)';
                } else {
                    $assignment->target_badge_label = $classNames->take(2)->implode(', ') . ' +' . ($siblingsCount - 2) . ' Kelas';
                }
            } else {
                $assignment->target_badge_label = $assignment->schoolClass->name ?? 'Semua';
            }
        }

        $subjects = $this->getScopedSubjects();
        $classes = $this->getScopedClasses();

        return view('lms.assignments.index', compact('assignments', 'subjects', 'classes'));
    }

    public function create()
    {
        $subjects = $this->getScopedSubjects();
        $classes = $this->getScopedClasses();
        $allClasses = \App\Models\SchoolClass::orderBy('name')->get();
        return view('lms.assignments.create', compact('subjects', 'classes', 'allClasses'));
    }

    public function store(Request $request)
    {
        // Tetapkan deskripsi berdasarkan tipe tugas
        $description = null;
        if ($request->assignment_type == 'file_upload') {
            $description = $request->description_file;
        } elseif ($request->assignment_type == 'quiz') {
            $description = $request->description_quiz;
        } elseif ($request->assignment_type == 'link') {
            $description = $request->description_link;
        } elseif ($request->assignment_type == 'interactive_video') {
            $description = "Tugas Video Interaktif. Silakan tonton video ini dengan saksama dan jawab pertanyaan yang muncul secara otomatis di tengah video.";
        } elseif ($request->assignment_type == 'offline') {
            $description = $request->description_offline ?? $request->description ?? "Tugas / Penilaian Tatap Muka di Kelas.";
        } else {
            $description = $request->description;
        }

        if (empty($description)) {
            $description = ($request->assignment_type == 'offline') 
                ? "Tugas / Penilaian Tatap Muka di Kelas." 
                : "Instruksi tugas pembelajaran.";
        }

        $request->merge(['description' => $description]);

        // Validasi diperbarui untuk mendukung 'interactive_video', 'offline', dan 'multiple'
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'topic_id' => 'nullable|exists:topics,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'attachment_file' => 'nullable|file|max:30720',
            'deadline' => 'required',
            'description' => 'required|string',
            'assignment_type' => 'required|in:file_upload,quiz,link,interactive_video,offline',
            'target_type' => 'required|in:grade,class,multiple',
            'class_id' => 'required_if:target_type,class|nullable|exists:classes,id',
            'class_ids' => 'required_if:target_type,multiple|nullable|array',
            'class_ids.*' => 'exists:classes,id',
            'target_grade' => 'required_if:target_type,grade|nullable',
            'link_url' => 'nullable|required_if:assignment_type,link|url',
            'youtube_url' => 'nullable|required_if:assignment_type,interactive_video|url',
            'duration_minutes' => 'nullable|required_if:assignment_type,quiz|integer|min:1',
            'questions' => 'nullable|required_if:assignment_type,quiz|array',
            'interactive_questions' => 'nullable|required_if:assignment_type,interactive_video|array',
        ]);

        $teacherId = Auth::id();
        $now = now(); 

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('lms-covers', 'public');
        }

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment_file')) {
            $attFile = $request->file('attachment_file');
            $attachmentPath = $attFile->store('lms-assignments', 'public');
            $attachmentName = $attFile->getClientOriginalName();
        }

        try {
            $deadline = \Carbon\Carbon::parse($request->deadline)->format('Y-m-d H:i:s');
            $firstAssignment = null;

            \Illuminate\Support\Facades\DB::transaction(function () use ($request, $teacherId, $description, $deadline, $now, $coverPath, $attachmentPath, $attachmentName, &$firstAssignment) {
                
                $targetClassIds = [];
                if ($request->target_type == 'class') {
                    if ($request->filled('class_id')) $targetClassIds[] = $request->class_id;
                } elseif ($request->target_type == 'multiple') {
                    $targetClassIds = $request->class_ids ?? [];
                } elseif ($request->target_type == 'grade') {
                    $classes = \App\Models\SchoolClass::where('name', 'like', $request->target_grade . '%')->get();
                    foreach ($classes as $c) {
                        $targetClassIds[] = $c->id;
                    }
                }

                $targetClassIds = array_values(array_unique(array_filter($targetClassIds)));

                if (empty($targetClassIds)) {
                    throw new \Exception("Silakan pilih minimal satu kelas tujuan.");
                }

                foreach ($targetClassIds as $classId) {
                    
                    $finalLinkUrl = null;
                    if ($request->assignment_type == 'link') {
                        $finalLinkUrl = $request->link_url;
                    } elseif ($request->assignment_type == 'interactive_video') {
                        $finalLinkUrl = $request->youtube_url;
                    }

                    $assignment = \App\Models\LmsAssignment::create([
                        'teacher_id' => $teacherId,
                        'subject_id' => $request->subject_id,
                        'topic_id' => $request->topic_id, // <--- SIMPAN KE DATABASE
                        'class_id' => $classId,
                        'title' => $request->title,
                        'cover_image' => $coverPath,
                        'file_path' => $attachmentPath,
                        'file_name' => $attachmentName,
                        'description' => $description,
                        'deadline' => $deadline,
                        'assignment_type' => $request->assignment_type,
                        'link_url' => $finalLinkUrl,
                        'duration_minutes' => $request->assignment_type == 'quiz' ? $request->duration_minutes : null,
                        'allow_late_submission' => $request->has('allow_late_submission'),
                        'created_at' => $now, 
                        'updated_at' => $now,
                    ]);

                    if (!$firstAssignment) {
                        $firstAssignment = $assignment;
                    }

                    // ... (Logika simpan pertanyaan Kuis & Video Interaktif tetap sama)
                    // PROSES PENYIMPANAN SOAL KUIS BIASA
                    if ($request->assignment_type == 'quiz' && $request->has('questions')) {
                        foreach ($request->questions as $q) {
                            \App\Models\LmsQuizQuestion::create([
                                'assignment_id' => $assignment->id,
                                'question_text' => $q['text'] ?? '',
                                'question_type' => $q['type'] ?? 'multiple_choice',
                                'options' => $q['options'] ?? null, 
                                'correct_answer' => $q['correct'] ?? null,
                                'points' => $q['points'] ?? 10,
                            ]);
                        }
                    }

                    // PROSES PENYIMPANAN SOAL VIDEO INTERAKTIF
                    if ($request->assignment_type == 'interactive_video' && $request->has('interactive_questions')) {
                        foreach ($request->interactive_questions as $iq) {
                            $totalSeconds = ((int)($iq['minute'] ?? 0) * 60) + (int)($iq['second'] ?? 0);
                            $options = $iq['options'] ?? [];
                            $options['time_trigger'] = $totalSeconds;

                            \App\Models\LmsQuizQuestion::create([
                                'assignment_id' => $assignment->id,
                                'question_text' => $iq['text'] ?? '',
                                'question_type' => 'multiple_choice', 
                                'options' => $options, 
                                'correct_answer' => $iq['correct'] ?? null,
                                'points' => 10,
                            ]);
                        }
                    }
                }
            });

            if ($request->boolean('redirect_to_submissions') && $firstAssignment) {
                return redirect()->route('lms.assignments.submissions', $firstAssignment->id)->with('success', 'Tugas offline berhasil dibuat! Silakan masukkan nilai siswa di bawah ini.');
            }

            return redirect()->route('lms.assignments.index')->with('success', 'Tugas berhasil diterbitkan!');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $assignment = LmsAssignment::findOrFail($id);
        
        if (Auth::user()->role !== 'admin' && $assignment->teacher_id !== Auth::id()) {
            abort(403);
        }

        $siblingsCount = LmsAssignment::where('teacher_id', $assignment->teacher_id)
            ->where('title', $assignment->title)
            ->where('created_at', $assignment->created_at)
            ->count();

        $isBulk = $siblingsCount > 1;

        $subjects = $this->getScopedSubjects();
        if ($assignment->subject_id && !$subjects->contains('id', $assignment->subject_id)) {
            $currSub = Subject::find($assignment->subject_id);
            if ($currSub) $subjects->push($currSub);
        }

        $classes = $this->getScopedClasses();
        if ($assignment->class_id && !$classes->contains('id', $assignment->class_id)) {
            $currClass = SchoolClass::find($assignment->class_id);
            if ($currClass) $classes->push($currClass);
        }

        return view('lms.assignments.edit', compact('assignment', 'subjects', 'classes', 'isBulk'));
    }

    public function update(Request $request, $id)
    {
        $assignment = LmsAssignment::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $assignment->teacher_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'topic_id' => 'required|exists:topics,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'attachment_file' => 'nullable|file|max:30720',
            'deadline' => 'required',
            'description' => 'required|string',
            'link_url' => 'nullable|url',
        ]);

        $coverPath = $assignment->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($coverPath && Storage::disk('public')->exists($coverPath)) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('lms-covers', 'public');
        }

        $filePath = $assignment->file_path;
        $fileName = $assignment->file_name;

        if ($request->boolean('delete_attachment') && $filePath) {
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = null;
            $fileName = null;
        }

        if ($request->hasFile('attachment_file')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $attFile = $request->file('attachment_file');
            $filePath = $attFile->store('lms-assignments', 'public');
            $fileName = $attFile->getClientOriginalName();
        }

        try {
            $deadline = Carbon::parse($request->deadline)->format('Y-m-d H:i:s');

            DB::transaction(function () use ($request, $assignment, $deadline, $coverPath, $filePath, $fileName) {
                $siblings = LmsAssignment::where('teacher_id', $assignment->teacher_id)
                    ->where('title', $assignment->title)
                    ->where('created_at', $assignment->created_at)
                    ->get();

                if ($siblings->isEmpty()) $siblings = collect([$assignment]);

                foreach ($siblings as $target) {
                    $target->update([
                        'title' => $request->title,
                        'subject_id' => $request->subject_id,
                        'topic_id' => $request->topic_id,
                        'cover_image' => $coverPath,
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'deadline' => $deadline,
                        'description' => $request->description,
                        'link_url' => $request->link_url, 
                        'duration_minutes' => $request->duration_minutes,
                        'allow_late_submission' => $request->has('allow_late_submission'),
                    ]);
                }
            });

            return redirect()->route('lms.assignments.index')->with('success', 'Tugas berhasil diperbarui untuk semua kelas terkait.');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal update: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $assignment = LmsAssignment::findOrFail($id);
        
        if ($user->role !== 'admin' && $assignment->teacher_id !== $user->id) abort(403);
        
        $siblings = LmsAssignment::where('teacher_id', $assignment->teacher_id)
            ->where('title', $assignment->title)
            ->where('created_at', $assignment->created_at)
            ->get();

        if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
            Storage::disk('public')->delete($assignment->file_path);
        }

        foreach ($siblings as $target) {
            $target->delete();
        }

        return redirect()->route('lms.assignments.index')->with('success', 'Tugas dihapus dari semua kelas.');
    }

    public function submissions(LmsAssignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $assignment->teacher_id !== $user->id) abort(403);

        // 1. CARI SAUDARA (Assignment di kelas lain yang satu paket)
        $siblings = LmsAssignment::where('teacher_id', $assignment->teacher_id)
            ->where('title', $assignment->title)
            ->where('created_at', $assignment->created_at)
            ->get();

        // 2. Kumpulkan ID Assignment & ID Kelas
        $assignmentIds = $siblings->pluck('id');
        $classIds = $siblings->pluck('class_id');

        // 3. Ambil Submission DENGAN RELASI ANSWER        
        $submissions = LmsSubmission::with(['student.schoolClass', 'answers.question']) 
            ->whereIn('assignment_id', $assignmentIds)
            ->get()
            ->keyBy('student_id'); 
        
        // 4. Ambil Siswa dari SEMUA kelas terkait
        $allStudents = Student::with('schoolClass')
                        ->whereIn('class_id', $classIds)
                        ->orderBy('class_id')
                        ->orderBy('name')
                        ->get();

        // 5. Inject properti tambahan untuk View
        $assignment->is_bulk = $siblings->count() > 1;
        $classNames = \App\Models\SchoolClass::whereIn('id', $classIds)->pluck('name');
        $assignment->classes_label = $classNames->implode(', ');
        
        if ($assignment->is_bulk && $assignment->schoolClass) {
             preg_match('/\d+/', $assignment->schoolClass->name, $matches);
             $assignment->target_grade = $matches[0] ?? ''; 
        }

        return view('lms.assignments.submissions', compact('assignment', 'submissions', 'allStudents'));
    }

     /**
     * TAMBAHAN: Melihat Detail Jawaban Kuis Siswa
     */
    public function showSubmissionDetail(LmsSubmission $submission)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $submission->assignment->teacher_id !== $user->id) {
            abort(403);
        }

        // Load relasi ke tugas, siswa, dan jawaban detailnya
        $submission->load(['assignment', 'student.schoolClass', 'answers.question']);

        return view('lms.assignments.submission_detail', compact('submission'));
    }

    public function grade(Request $request, LmsSubmission $submission)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $submission->assignment->teacher_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'grade' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string|max:255'
        ]);

        $submission->update([
            'grade' => $request->grade,
            'teacher_feedback' => $request->feedback
        ]);

        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    /**
     * Simpan / Perbarui nilai siswa individual (Mendukung siswa yang belum submit / tugas offline)
     */
    public function gradeStudent(Request $request, LmsAssignment $assignment, Student $student)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $assignment->teacher_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'grade' => 'nullable|integer|min:0|max:100',
            'feedback' => 'nullable|string|max:255'
        ]);

        // Cek tugas kelas yang cocok jika ini tugas multi-kelas
        $targetAssignment = $assignment;
        if ($assignment->class_id !== $student->class_id) {
            $sibling = LmsAssignment::where('teacher_id', $assignment->teacher_id)
                ->where('title', $assignment->title)
                ->where('created_at', $assignment->created_at)
                ->where('class_id', $student->class_id)
                ->first();
            if ($sibling) {
                $targetAssignment = $sibling;
            }
        }

        $gradeVal = ($request->grade !== '' && $request->grade !== null) ? (int)$request->grade : null;

        $submission = LmsSubmission::updateOrCreate(
            [
                'assignment_id' => $targetAssignment->id,
                'student_id' => $student->id,
            ],
            [
                'grade' => $gradeVal,
                'teacher_feedback' => $request->feedback,
                'submitted_at' => now(),
            ]
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'submission_id' => $submission->id,
                'grade' => $submission->grade,
                'message' => 'Nilai berhasil disimpan.'
            ]);
        }

        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    /**
     * Simpan nilai massal (Batch Save) untuk seluruh siswa
     */
    public function gradeBulk(Request $request, LmsAssignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $assignment->teacher_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.grade' => 'nullable',
            'grades.*.feedback' => 'nullable|string|max:255',
        ]);

        // Kumpulkan saudara tugas untuk penugasan multi-kelas
        $siblings = LmsAssignment::where('teacher_id', $assignment->teacher_id)
            ->where('title', $assignment->title)
            ->where('created_at', $assignment->created_at)
            ->get()
            ->keyBy('class_id');

        $studentIds = collect($request->grades)->pluck('student_id')->filter();
        $students = Student::whereIn('id', $studentIds)->get()->keyBy('id');

        $saved = 0;
        foreach ($request->grades as $item) {
            $sId = $item['student_id'] ?? null;
            $gVal = $item['grade'] ?? null;
            $fVal = $item['feedback'] ?? null;

            if (!$sId || !isset($students[$sId])) continue;
            
            // Simpan jika nilai diisi (atau angka 0)
            if ($gVal !== null && $gVal !== '') {
                $targetStudent = $students[$sId];
                $targetAssignment = $siblings->get($targetStudent->class_id) ?? $assignment;

                LmsSubmission::updateOrCreate(
                    [
                        'assignment_id' => $targetAssignment->id,
                        'student_id' => $targetStudent->id,
                    ],
                    [
                        'grade' => (int)$gVal,
                        'teacher_feedback' => $fVal,
                        'submitted_at' => now(),
                    ]
                );
                $saved++;
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'saved' => $saved,
                'message' => "Berhasil menyimpan {$saved} nilai siswa."
            ]);
        }

        return back()->with('success', "Berhasil menyimpan {$saved} nilai siswa.");
    }

    public function destroySubmission($id)
    {
        $submission = LmsSubmission::findOrFail($id);
        
        if (Auth::user()->role !== 'admin' && $submission->assignment->teacher_id !== Auth::id()) {
            abort(403);
        }

        $submission->delete();

        return back()->with('success', 'Data jawaban siswa berhasil dihapus. Siswa dapat mengerjakan ulang.');
    }
}