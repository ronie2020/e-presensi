<?php

namespace App\Http\Controllers;

use App\Models\LmsMaterial;
use App\Models\LmsMaterialAttachment; 
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\TeachingLoad;
use App\Models\Timetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Traits\TeacherScopeTrait;

class LmsMaterialController extends Controller
{
    use TeacherScopeTrait;
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $subQuery = LmsMaterial::selectRaw('MIN(id) as id')
            ->where('teacher_id', $user->id)
            ->groupBy('title', 'subject_id', 'created_at');

        if ($request->filled('search')) {
            $subQuery->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('subject')) {
            $subQuery->where('subject_id', $request->subject);
        }        

        $subQuery->groupBy('title', 'subject_id', 'created_at');

        $materials = LmsMaterial::whereIn('id', $subQuery)
            ->with(['subject', 'schoolClass', 'attachments']) 
            ->withCount('discussions')
            ->latest()
            ->paginate(12)
            ->withQueryString(); 

        foreach ($materials as $material) {
            $siblings = LmsMaterial::with('schoolClass')
                ->where('teacher_id', $user->id)
                ->where('title', $material->title)
                ->where('created_at', $material->created_at)
                ->get();

            $siblingsCount = $siblings->count();
            
            $material->is_bulk = $siblingsCount > 1;
            $material->total_classes = $siblingsCount;

            $classNames = $siblings->pluck('schoolClass.name')->filter()->values();
            $material->classes_list = $classNames->implode(', ');

            if ($material->is_bulk) {
                preg_match('/\d+/', $material->schoolClass->name ?? '', $matches);
                $grade = $matches[0] ?? '';
                $allGradeCount = $grade ? SchoolClass::where('name', 'like', $grade . '%')->count() : 0;

                if ($allGradeCount > 0 && $siblingsCount >= $allGradeCount) {
                    $material->target_badge_label = 'Semua Kelas ' . $grade . ' (' . $siblingsCount . ')';
                } elseif ($classNames->count() <= 3) {
                    $material->target_badge_label = $classNames->implode(', ') . ' (' . $siblingsCount . ' Kelas)';
                } else {
                    $material->target_badge_label = $classNames->take(2)->implode(', ') . ' +' . ($siblingsCount - 2) . ' Kelas';
                }
            } else {
                $material->target_badge_label = $material->schoolClass->name ?? 'Semua Kelas';
            }
        }

        $subjects = $this->getScopedSubjects();
        $classes = $this->getScopedClasses();

        return view('lms.materials.index', compact('materials', 'subjects', 'classes'));
    }

    public function create()
    {
        $subjects = $this->getScopedSubjects();
        $classes = $this->getScopedClasses();
        $allClasses = SchoolClass::orderBy('name')->get();
        return view('lms.materials.create', compact('subjects', 'classes', 'allClasses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'topic_id' => 'required|exists:topics,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'resume' => 'nullable|string', 
            'target_type' => 'required|in:class,multiple,grade',
            'class_id' => 'nullable|required_if:target_type,class|exists:classes,id', 
            'class_ids' => 'nullable|required_if:target_type,multiple|array',
            'class_ids.*' => 'exists:classes,id',
            'target_grade' => 'nullable|required_if:target_type,grade',
            'new_attachments' => 'nullable|array',
            'new_attachments.*.file' => 'nullable|file|max:30720', 
            'new_attachments.*.link' => 'nullable|url',
            'new_attachments.*.type' => 'required_with:new_attachments|in:file,video,link',
        ]);

        $teacherId = Auth::id();
        $now = now(); 

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('lms-covers', 'public');
        }

        DB::transaction(function () use ($request, $teacherId, $now, $coverPath) {
            $targetClassIds = [];
            
            if ($request->target_type == 'class') {
                if ($request->class_id) $targetClassIds[] = $request->class_id;
            } elseif ($request->target_type == 'multiple') {
                $targetClassIds = $request->class_ids ?? [];
            } elseif ($request->target_type == 'grade') {
                $classes = SchoolClass::where('name', 'like', $request->target_grade . '%')->get();
                foreach ($classes as $c) $targetClassIds[] = $c->id;
            }

            $targetClassIds = array_values(array_unique(array_filter($targetClassIds)));

            if (empty($targetClassIds)) return; 

            $processedAttachments = [];
            if ($request->has('new_attachments')) {
                foreach ($request->new_attachments as $index => $item) {
                    $path = null;
                    // Pastikan 'name' tidak null jika kosong dari frontend
                    $name = !empty($item['name']) ? $item['name'] : 'Lampiran';
                    $type = $item['type'] ?? 'file';

                    if ($type == 'file' && isset($item['file'])) {
                        $file = $item['file'];
                        $path = $file->store('lms-materials', 'public');
                        // Gunakan nama file asli jika 'name' dari input kosong/default
                        if ($name == 'Lampiran') {
                            $name = $file->getClientOriginalName();
                        }
                    } elseif (($type == 'link' || $type == 'video') && isset($item['link'])) {
                        // Pastikan key 'link' dibaca
                        $path = $item['link'];
                    }

                    if ($path) {
                        $processedAttachments[] = [
                            'path' => $path,
                            'name' => $name,
                            'type' => $type
                        ];
                    }
                }
            }
            foreach ($targetClassIds as $classId) {
                $material = LmsMaterial::create([
                    'teacher_id' => $teacherId,
                    'subject_id' => $request->subject_id,
                    'topic_id' => $request->topic_id,
                    'class_id' => $classId,
                    'title' => $request->title,
                    'cover_image' => $coverPath,
                    'resume' => $request->resume,           
                    'type' => 'document', 
                    'created_at' => $now, 
                    'updated_at' => $now,
                ]);

                foreach ($processedAttachments as $att) {
                    LmsMaterialAttachment::create([
                        'material_id' => $material->id,
                        'file_path' => $att['path'],
                        'file_name' => $att['name'],
                        'file_type' => $att['type']
                    ]);
                }
            }
        });

        Cache::forget('landing_featured_materials');

        return redirect()->route('lms.materials.index')->with('success', 'Materi berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $material = LmsMaterial::with('attachments')->findOrFail($id);
        
        if (Auth::user()->role !== 'admin' && $material->teacher_id !== Auth::id()) {
            abort(403);
        }

        $siblingsCount = LmsMaterial::where('teacher_id', $material->teacher_id)
            ->where('title', $material->title)
            ->where('created_at', $material->created_at)
            ->count();

        $isBulk = $siblingsCount > 1;

        $subjects = $this->getScopedSubjects();
        if ($material->subject_id && !$subjects->contains('id', $material->subject_id)) {
            $currSub = Subject::find($material->subject_id);
            if ($currSub) $subjects->push($currSub);
        }

        $classes = $this->getScopedClasses();
        if ($material->class_id && !$classes->contains('id', $material->class_id)) {
            $currClass = SchoolClass::find($material->class_id);
            if ($currClass) $classes->push($currClass);
        }

        return view('lms.materials.edit', compact('material', 'subjects', 'classes', 'isBulk'));
    }

    public function update(Request $request, $id)
    {
        $material = LmsMaterial::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $material->teacher_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'resume' => 'nullable|string',
            'new_attachments' => 'nullable|array',
            'new_attachments.*.file' => 'nullable|file|max:30720',
            'topic_id' => 'required|exists:topics,id',
        ]);

        $coverPath = $material->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($coverPath && Storage::disk('public')->exists($coverPath)) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('lms-covers', 'public');
        }

        DB::transaction(function () use ($request, $material, $coverPath) {
            
            $siblings = LmsMaterial::where('teacher_id', $material->teacher_id)
                ->where('title', $material->title)
                ->where('created_at', $material->created_at)
                ->get();

            if ($siblings->isEmpty()) $siblings = collect([$material]);

            foreach ($siblings as $targetMaterial) {
                $targetMaterial->update([
                    'title' => $request->title,
                    'subject_id' => $request->subject_id,
                    'topic_id' => $request->topic_id,
                    'cover_image' => $coverPath,
                    'resume' => $request->resume,
                ]);

                if ($request->has('delete_attachments')) {
                    foreach ($request->delete_attachments as $attId) {
                        $attToDelete = LmsMaterialAttachment::find($attId);
                        if ($attToDelete) {
                            $relatedAttachments = LmsMaterialAttachment::whereIn('material_id', $siblings->pluck('id'))
                                ->where('file_path', $attToDelete->file_path)
                                ->get();

                            foreach($relatedAttachments as $relAtt) {
                                if ($relAtt->file_type == 'file' && Storage::disk('public')->exists($relAtt->file_path)) {
                                    Storage::disk('public')->delete($relAtt->file_path); 
                                }
                                $relAtt->delete();
                            }
                        }
                    }
                }
            }

            if ($request->has('new_attachments')) {
                foreach ($request->new_attachments as $item) {
                    $path = null;
                    $name = !empty($item['name']) ? $item['name'] : 'Lampiran';
                    $type = $item['type'] ?? 'file';

                    if ($type == 'file' && isset($item['file'])) {
                        $file = $item['file'];
                        $path = $file->store('lms-materials', 'public');
                        if ($name == 'Lampiran') {
                            $name = $file->getClientOriginalName();
                        }
                    } elseif (($type == 'link' || $type == 'video') && isset($item['link'])) {
                        $path = $item['link'];
                    }

                    if ($path) {
                        foreach ($siblings as $targetMaterial) {
                            LmsMaterialAttachment::create([
                                'material_id' => $targetMaterial->id,
                                'file_path' => $path,
                                'file_name' => $name,
                                'file_type' => $type
                            ]);
                        }
                    }
                }
            }
        });

        Cache::forget('landing_featured_materials');

        return redirect()->route('lms.materials.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $material = LmsMaterial::findOrFail($id);

        if ($user->role !== 'admin' && $material->teacher_id !== $user->id) abort(403);
        
        $siblings = LmsMaterial::where('teacher_id', $material->teacher_id)
            ->where('title', $material->title)
            ->where('created_at', $material->created_at)
            ->get();

        foreach ($siblings as $target) {
            foreach($target->attachments as $att) {
                if($att->file_type == 'file' && Storage::disk('public')->exists($att->file_path)) {
                    Storage::disk('public')->delete($att->file_path);
                }
            }
            $target->delete(); 
        }

        Cache::forget('landing_featured_materials');

        return redirect()->route('lms.materials.index')->with('success', 'Materi berhasil dihapus.');
    }

    public function download($id)
    {
        $material = LmsMaterial::with('attachments')->findOrFail($id);
        $attachment = $material->attachments->where('file_type', 'file')->first();

        if ($attachment && Storage::disk('public')->exists($attachment->file_path)) {
            return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
        }

        return back()->with('error', 'File tidak ditemukan.');
    }
  
    public function readers($id)
    {
        $user = Auth::user();
        $material = LmsMaterial::with('subject')->findOrFail($id);

        if ($user->role !== 'admin' && $material->teacher_id !== $user->id) {
            abort(403);
        }

        $siblings = LmsMaterial::where('teacher_id', $material->teacher_id)
            ->where('title', $material->title)
            ->where('created_at', $material->created_at)
            ->pluck('id');

        $logs = \App\Models\LmsMaterialLog::with('student.schoolClass')
            ->whereIn('material_id', $siblings)
            ->get()
            ->sortBy(function($log) {
                $className = $log->student?->schoolClass?->name ?? '';
                $studentName = $log->student?->name ?? '';
                return $className . '-' . $studentName;
            });

        return view('lms.materials.readers', compact('material', 'logs'));
    }

    public function previewPlayer($subjectId, $classId)
    {
        $subject = \App\Models\Subject::findOrFail($subjectId);
        
        $materials = \App\Models\LmsMaterial::with(['attachments', 'topic'])
            ->where('subject_id', $subjectId)
            ->where('class_id', $classId)
            ->get();

        $assignments = \App\Models\LmsAssignment::with(['questions', 'topic'])
            ->where('subject_id', $subjectId)
            ->where('class_id', $classId)
            ->get();
            
        $combined = $materials->concat($assignments)->sortBy(function($item) {
            $topicOrder = $item->topic ? $item->topic->order_number : 999;
            return sprintf('%05d-%s', $topicOrder, $item->created_at->timestamp);
        })->values();

        $syllabus = [];

        foreach ($combined as $item) {
            $groupTitle = $item->topic ? 'BAB ' . $item->topic->order_number . ': ' . $item->topic->title : 'Materi Umum / Tanpa Bab';

            if ($item instanceof \App\Models\LmsMaterial) {
                
                if (!empty($item->resume)) {
                    $syllabus[] = [
                        'id' => 'm_' . $item->id . '_intro',
                        'db_id' => $item->id,
                        'group_title' => $groupTitle,
                        'title' => $item->title,
                        'type' => 'text',
                        'content' => $item->resume,
                        'completed' => true,
                        'locked' => false,
                    ];
                }

                foreach ($item->attachments as $att) {
                    $type = 'file';
                    
                    $cleanPath = str_replace(['public\\', 'public/'], '', $att->file_path);
                    $attachmentUrl = str_starts_with($cleanPath, 'http') ? $cleanPath : asset('storage/' . $cleanPath);

                    if ($att->file_type == 'video' || str_contains($att->file_path, 'youtube') || str_contains($att->file_path, 'youtu.be')) {
                        $type = 'video';
                        $attachmentUrl = $att->file_path; 
                    } elseif ($att->file_type == 'link') {
                        $type = 'link';
                        $attachmentUrl = $att->file_path; 
                    }

                    $syllabus[] = [
                        'id' => 'm_' . $item->id . '_att_' . $att->id,
                        'db_id' => $item->id,
                        'group_title' => $groupTitle,
                        'title' => $att->file_name ?? 'Lampiran ' . strtoupper($type),
                        'type' => $type,
                        'file_url' => $attachmentUrl,
                        'completed' => true,
                        'locked' => false,
                    ];
                }

                if (empty($item->resume) && $item->attachments->isEmpty()) {
                    $syllabus[] = [
                        'id' => 'm_' . $item->id . '_empty',
                        'db_id' => $item->id,
                        'group_title' => $groupTitle,
                        'title' => $item->title,
                        'type' => 'text',
                        'content' => 'Materi ini belum memiliki konten.',
                        'completed' => true,
                        'locked' => false,
                    ];
                }
            } 
            else {
                $syllabus[] = [
                    'id' => 'a_' . $item->id,
                    'db_id' => $item->id,
                    'group_title' => $groupTitle,
                    'title' => 'Tugas: ' . $item->title,
                    'type' => 'assignment', 
                    'assignment_type' => $item->assignment_type,
                    'content' => $item->description,
                    'duration' => $item->duration_minutes,
                    'link_url' => $item->link_url,
                    'attachment_file' => $item->file_path ? asset('storage/' . str_replace(['public/', 'public\\'], '', $item->file_path)) : null,
                    'attachment_name' => $item->file_name ?? 'Berkas Lampiran Tugas',
                    'grade' => null,
                    'completed' => true,
                    'locked' => false,
                    'questions' => clone $item->questions,
                ];
            }
        }

        return view('students.lms.learning-player', [
            'subject' => $subject,
            'syllabusJson' => json_encode($syllabus),
            'isPreview' => true 
        ]);
    }

    public function monitoring(Request $request)
    {
        $user = Auth::user();

        $classes = $this->getScopedClasses();
        $subjects = $this->getScopedSubjects();

        $selectedClassId = $request->input('class_id', $classes->first()?->id);
        $selectedSubjectId = $request->input('subject_id', $subjects->first()?->id);

        if (!$classes->contains('id', $selectedClassId)) {
            $selectedClassId = $classes->first()?->id;
        }
        if (!$subjects->contains('id', $selectedSubjectId)) {
            $selectedSubjectId = $subjects->first()?->id;
        }

        $studentsData = collect();
        $materialsCount = 0;
        $assignmentsCount = 0;
        $totalStudentsCount = 0;
        $completedStudentsCount = 0;
        $warningStudentsCount = 0;
        $avgProgress = 0;

        if ($selectedClassId && $selectedSubjectId) {
            $materialsQuery = LmsMaterial::where('subject_id', $selectedSubjectId)
                ->where(function($q) use ($selectedClassId) {
                    $q->where('class_id', $selectedClassId)->orWhereNull('class_id');
                });

            $assignmentsQuery = \App\Models\LmsAssignment::where('subject_id', $selectedSubjectId)
                ->where(function($q) {
                    $q->whereNull('description')
                      ->orWhere('description', 'not like', '%CBT%');
                })
                ->where(function($q) use ($selectedClassId) {
                    $q->where('class_id', $selectedClassId)->orWhereNull('class_id');
                });

            // Jika user adalah Guru, hanya ambil materi & tugas yang dibuat oleh guru yang bersangkutan
            if (!in_array($user->role, ['Admin', 'Superadmin', 'Kepala Sekolah'])) {
                $materialsQuery->where('teacher_id', $user->id);
                $assignmentsQuery->where('teacher_id', $user->id);
            }

            $materials = $materialsQuery->get();
            $assignments = $assignmentsQuery->get();

            $materialsCount = $materials->count();
            $assignmentsCount = $assignments->count();
            $totalItems = $materialsCount + $assignmentsCount;

            $students = Student::where('class_id', $selectedClassId)
                ->where(function($q) {
                    $q->where('status', 'active')->orWhereNull('status');
                })
                ->orderBy('name')
                ->get();

            $totalStudentsCount = $students->count();
            $materialIds = $materials->pluck('id');
            $assignmentIds = $assignments->pluck('id');

            $allLogs = \App\Models\LmsMaterialLog::whereIn('material_id', $materialIds)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->groupBy('student_id');

            $allSubmissions = \App\Models\LmsSubmission::whereIn('assignment_id', $assignmentIds)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->groupBy('student_id');

            $totalProgressSum = 0;

            foreach ($students as $student) {
                $studentLogs = $allLogs->get($student->id, collect());
                $studentSubmissions = $allSubmissions->get($student->id, collect());

                $readMaterialsCount = $studentLogs->pluck('material_id')->unique()->count();
                $submittedAssignmentsCount = $studentSubmissions->pluck('assignment_id')->unique()->count();

                $completedCount = $readMaterialsCount + $submittedAssignmentsCount;
                $progressPercent = $totalItems > 0 ? round(($completedCount / $totalItems) * 100) : 0;

                $totalProgressSum += $progressPercent;

                if ($totalItems === 0) {
                    $status = 'Belum Ada Konten';
                    $badgeClass = 'bg-slate-100 dark:bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-500/20';
                } elseif ($progressPercent >= 100) {
                    $completedStudentsCount++;
                    $status = 'Selesai Total';
                    $badgeClass = 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20';
                } elseif ($progressPercent >= 50) {
                    $status = 'Progres Baik';
                    $badgeClass = 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 border-sky-200 dark:border-sky-500/20';
                } elseif ($progressPercent > 0) {
                    $status = 'Belum Tuntas';
                    $warningStudentsCount++;
                    $badgeClass = 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-200 dark:border-amber-500/20';
                } else {
                    $status = 'Belum Mulai';
                    $warningStudentsCount++;
                    $badgeClass = 'bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-200 dark:border-rose-500/20';
                }

                $studentsData->push([
                    'student' => $student,
                    'read_materials' => $readMaterialsCount,
                    'submitted_assignments' => $submittedAssignmentsCount,
                    'total_items' => $totalItems,
                    'progress_percent' => $progressPercent,
                    'status' => $status,
                    'badge_class' => $badgeClass
                ]);
            }

            $avgProgress = $totalStudentsCount > 0 ? round($totalProgressSum / $totalStudentsCount) : 0;
        }

        return view('lms.monitoring.index', compact(
            'classes',
            'subjects',
            'selectedClassId',
            'selectedSubjectId',
            'studentsData',
            'materialsCount',
            'assignmentsCount',
            'totalStudentsCount',
            'completedStudentsCount',
            'warningStudentsCount',
            'avgProgress'
        ));
    }
}