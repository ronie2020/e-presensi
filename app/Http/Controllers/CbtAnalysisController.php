<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\CbtExam;
use App\Models\Student;
use App\Models\Subject;
use App\Models\LmsAssignment;
use App\Models\LmsSubmission;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CbtScoreExport;
use Illuminate\Support\Str;

class CbtAnalysisController extends Controller
{
    /**
     * Tampilkan Hasil Ujian Global (Semua Ujian)
     */
    public function results() 
    { 
        $results = DB::table('cbt_student_exams')
            ->join('students', 'cbt_student_exams.student_id', '=', 'students.id')
            ->join('cbt_exams', 'cbt_student_exams.cbt_exam_id', '=', 'cbt_exams.id')
            ->leftJoin('classes', 'students.class_id', '=', 'classes.id')
            ->where('cbt_student_exams.status', 'finished')
            ->select('cbt_student_exams.*', 'students.name as student_name', 'classes.name as class_name', 'cbt_exams.title as exam_title', 'cbt_exams.subject_name')
            ->orderBy('cbt_student_exams.created_at', 'desc')
            ->paginate(20);

        return view('cbt.results', compact('results'));
    }

    /**
     * Tampilkan Rekap Nilai per Ujian (Mendukung filter per tingkat, per kelas, dan pengurutan)
     */
    public function recap(Request $request, $id)
    {
        $exam = CbtExam::findOrFail($id);
        $allResults = $this->getRecapData($id);

        $selectedLevel = trim((string) $request->query('level', ''));
        $selectedClassId = $request->query('class_id', '');
        $selectedSort = $request->query('sort', 'score_desc');

        $availableLevels = $allResults->map(function ($row) {
            return preg_replace('/[^0-9]/', '', (string) ($row->class_name ?? ''));
        })->filter()->unique()->sort(SORT_NATURAL)->values();

        $availableClasses = $allResults->filter(function ($row) use ($selectedLevel) {
            if ($selectedLevel === '') return !empty($row->class_id);
            $lvl = preg_replace('/[^0-9]/', '', (string) ($row->class_name ?? ''));
            return $lvl === $selectedLevel && !empty($row->class_id);
        })->unique('class_id')->map(fn ($row) => [
            'id' => $row->class_id,
            'name' => $row->class_name ?? '-',
        ])->sortBy('name', SORT_NATURAL)->values();

        $results = $this->filterAndSortRecap($allResults, $selectedLevel, $selectedClassId, $selectedSort);

        $stats = [
            'average' => $results->avg('total_score') ?? 0,
            'max_score' => $results->max('total_score') ?? 0,
            'min_score' => $results->min('total_score') ?? 0,
            'passed_count' => $results->where('total_score', '>=', $exam->passing_grade)->count(),
        ];

        $sessionIds = $results->pluck('session_id')->filter()->values();
        $ungradedEssayCount = $sessionIds->isNotEmpty()
            ? DB::table('cbt_student_answers')
                ->join('cbt_questions', 'cbt_student_answers.cbt_question_id', '=', 'cbt_questions.id')
                ->whereIn('cbt_student_answers.cbt_student_exam_id', $sessionIds)
                ->where('cbt_questions.question_type', 'essay')
                ->whereNull('cbt_student_answers.score')
                ->count()
            : 0;

        return view('cbt.recap', compact(
            'exam',
            'results',
            'stats',
            'availableLevels',
            'availableClasses',
            'selectedLevel',
            'selectedClassId',
            'selectedSort',
            'ungradedEssayCount'
        ));
    }

    /**
     * Export Hasil Ujian (PDF/Excel) sesuai filter tingkat/kelas aktif
     */
    public function export(Request $request, $id, $type)
    {
        $exam = CbtExam::findOrFail($id);
        $allResults = $this->getRecapData($id);

        $selectedLevel = trim((string) $request->query('level', ''));
        $selectedClassId = $request->query('class_id', '');
        $selectedSort = $request->query('sort', 'score_desc');

        $results = $this->filterAndSortRecap($allResults, $selectedLevel, $selectedClassId, $selectedSort);

        $stats = [
            'average' => $results->avg('total_score') ?? 0,
            'max_score' => $results->max('total_score') ?? 0,
            'min_score' => $results->min('total_score') ?? 0,
            'passed_count' => $results->where('total_score', '>=', $exam->passing_grade)->count(),
        ];

        $fileName = 'REKAP_' . Str::slug($exam->title);

        if ($type == 'excel') {
            return Excel::download(new CbtScoreExport($results, $exam->passing_grade), $fileName . '.xlsx');
        } 
        
        return view('cbt.pdf_export', compact('exam', 'results', 'stats'));
    }

    private function filterAndSortRecap($results, string $level, $classId, string $sort)
    {
        $filtered = $results->filter(function ($row) use ($level, $classId) {
            if ($level !== '') {
                $rowLevel = preg_replace('/[^0-9]/', '', (string) ($row->class_name ?? ''));
                if ($rowLevel !== $level) {
                    return false;
                }
            }
            if ($classId !== '' && $classId !== null) {
                if ((string) $row->class_id !== (string) $classId) {
                    return false;
                }
            }
            return true;
        });

        if ($sort === 'class_name') {
            return $filtered->sort(function ($a, $b) {
                $clsCmp = strnatcasecmp((string) ($a->class_name ?? ''), (string) ($b->class_name ?? ''));
                return $clsCmp !== 0 ? $clsCmp : strcasecmp((string) $a->student_name, (string) $b->student_name);
            })->values();
        }

        if ($sort === 'name_asc') {
            return $filtered->sortBy('student_name', SORT_NATURAL | SORT_FLAG_CASE)->values();
        }

        return $filtered->sortByDesc('total_score')->values();
    }

    /**
     * Tampilkan Detail Jawaban per Siswa
     */
    public function resultDetail($exam_id, $student_id)
    {
        $exam = CbtExam::findOrFail($exam_id);
        $student = Student::with('schoolClass')->findOrFail($student_id);
        
        $examSession = DB::table('cbt_student_exams')
            ->where('cbt_exam_id', $exam_id)
            ->where('student_id', $student_id)
            ->first();

        if (!$examSession) {
            return back()->with('error', 'Siswa ini belum mengerjakan ujian.');
        }

        $answers = DB::table('cbt_student_answers')
            ->join('cbt_questions', 'cbt_student_answers.cbt_question_id', '=', 'cbt_questions.id')
            ->where('cbt_student_answers.cbt_student_exam_id', $examSession->id)
            ->select('cbt_questions.*', 'cbt_student_answers.answer as student_answer', 'cbt_student_answers.id as answer_id', 'cbt_student_answers.score', 'cbt_student_answers.is_correct')
            ->orderBy('cbt_questions.id', 'asc')
            ->get();

        $scoringService = app(\App\Services\CbtScoringService::class);

        $answers->transform(function ($item) use ($scoringService) {
            $decodedOptions = is_string($item->options) ? json_decode($item->options, true) : $item->options;
            $item->options = is_array($decodedOptions) ? $decodedOptions : [];
            $item->option_A = $item->options['A'] ?? '';
            $item->option_B = $item->options['B'] ?? '';
            $item->option_C = $item->options['C'] ?? '';
            $item->option_D = $item->options['D'] ?? '';
            $item->option_E = $item->options['E'] ?? '';

            if (!is_null($item->score)) {
                $item->computed_score = (float) $item->score;
                $item->computed_is_correct = (bool) $item->is_correct || ($item->computed_score > 0);
            } else {
                $scored = $scoringService->scoreQuestion($item, $item->student_answer);
                $item->computed_score = $scored['score'];
                $item->computed_is_correct = $scored['is_correct'] || ($scored['score'] > 0);
            }

            return $item;
        });

        $stats = [
            'correct' => $answers->filter(fn ($q) => (bool) ($q->computed_is_correct ?? false))->count(),
            'wrong'   => $answers->filter(fn ($q) => !($q->computed_is_correct ?? false) && !is_null($q->student_answer) && $q->student_answer !== '')->count(),
        ];

        return view('cbt.result_detail', compact('exam', 'student', 'examSession', 'answers', 'stats'));
    }

    /**
     * Tampilkan Analisis Butir Soal
     */
    public function analysis($id)
    {
        $exam = CbtExam::with('questions')->findOrFail($id);
        $finishedSessionIds = DB::table('cbt_student_exams')
            ->where('cbt_exam_id', $id)
            ->where('status', 'finished')
            ->pluck('id');
        
        $totalStudents = $finishedSessionIds->count();
        $allAnswers = DB::table('cbt_student_answers')
            ->whereIn('cbt_student_exam_id', $finishedSessionIds)
            ->get()
            ->groupBy('cbt_question_id'); 
            
        $tagAnalysis = []; 
            
        $analysis = $exam->questions->map(function($q) use ($allAnswers, $totalStudents, &$tagAnalysis) {
            $answers = $allAnswers->get($q->id);
            $stats = [
                'id' => $q->id,
                'type' => $q->question_type ?? 'choice', 
                'text' => strip_tags($q->question_text), 
                'correct_key' => $q->correct_answer,
                'tags' => $q->tags, 
                'correct_count' => 0,
                'wrong_count' => 0,
                'options' => ['A'=>0, 'B'=>0, 'C'=>0, 'D'=>0, 'E'=>0]
            ];
            
            if ($answers) {
                foreach($answers as $ans) {
                    if($stats['type'] === 'choice' || ($stats['type'] === 'true_false' && is_string($ans->answer) && strlen($ans->answer) === 1)) {
                        $val = strtoupper($ans->answer);
                        if(isset($stats['options'][$val])) $stats['options'][$val]++;
                    }

                    $isCorrect = false;
                    if(isset($ans->score) && $ans->score > 0) $isCorrect = true;
                    elseif(strcasecmp($ans->answer, $q->correct_answer) == 0) $isCorrect = true;

                    if($isCorrect) $stats['correct_count']++;
                    else $stats['wrong_count']++;
                }
            }

            if (!empty($q->tags)) {
                $tags = array_map('trim', explode(',', $q->tags));
                foreach ($tags as $tag) {
                    if (!isset($tagAnalysis[$tag])) {
                        $tagAnalysis[$tag] = ['correct' => 0, 'total' => 0];
                    }
                    $tagAnalysis[$tag]['correct'] += $stats['correct_count'];
                    $tagAnalysis[$tag]['total'] += $totalStudents;
                }
            }
            
            $p = $totalStudents > 0 ? ($stats['correct_count'] / $totalStudents) : 0;
            $difficulty = 'Sedang';
            $badgeColor = 'bg-blue-100 text-blue-700';
            if ($p > 0.70) { $difficulty = 'Mudah'; $badgeColor = 'bg-emerald-100 text-emerald-700'; }
            elseif ($p < 0.30) { $difficulty = 'Sukar'; $badgeColor = 'bg-rose-100 text-rose-700'; }
            
            $stats['difficulty_label'] = $difficulty;
            $stats['difficulty_badge'] = $badgeColor;
            $stats['difficulty_index'] = round($p * 100); 
            
            return (object) $stats;
        });
        
        return view('cbt.analysis', compact('exam', 'analysis', 'totalStudents', 'tagAnalysis'));
    }
    
    /**
     * Cetak Laporan Analisis Butir Soal (PDF)
     */
    public function printAnalysis($id)
    {
        $exam = CbtExam::with('questions')->findOrFail($id);
        $finishedSessionIds = DB::table('cbt_student_exams')
            ->where('cbt_exam_id', $id)
            ->where('status', 'finished')
            ->pluck('id');
        
        $totalStudents = $finishedSessionIds->count();
        $allAnswers = DB::table('cbt_student_answers')
            ->whereIn('cbt_student_exam_id', $finishedSessionIds)
            ->get()
            ->groupBy('cbt_question_id'); 
            
        $analysis = $exam->questions->map(function($q) use ($allAnswers, $totalStudents) {
            $answers = $allAnswers->get($q->id);
            $stats = [
                'id' => $q->id,
                'type' => $q->question_type ?? 'choice', 
                'text' => strip_tags($q->question_text), 
                'correct_key' => $q->correct_answer,
                'correct_count' => 0,
                'wrong_count' => 0,
                'options' => ['A'=>0, 'B'=>0, 'C'=>0, 'D'=>0, 'E'=>0]
            ];
            
            if ($answers) {
                foreach($answers as $ans) {
                    if($stats['type'] === 'choice' || ($stats['type'] === 'true_false' && is_string($ans->answer) && strlen($ans->answer) === 1)) {
                        $val = strtoupper($ans->answer);
                        if(isset($stats['options'][$val])) $stats['options'][$val]++;
                    }

                    $isCorrect = false;
                    if(isset($ans->score) && $ans->score > 0) $isCorrect = true;
                    elseif(strcasecmp($ans->answer, $q->correct_answer) == 0) $isCorrect = true;

                    if($isCorrect) $stats['correct_count']++;
                    else $stats['wrong_count']++;
                }
            }
            
            $p = $totalStudents > 0 ? ($stats['correct_count'] / $totalStudents) : 0;
            $difficulty = 'Sedang';
            $badgeColor = 'bg-blue-100 text-blue-700';
            if ($p > 0.70) { $difficulty = 'Mudah'; $badgeColor = 'bg-emerald-100 text-emerald-700'; }
            elseif ($p < 0.30) { $difficulty = 'Sukar'; $badgeColor = 'bg-rose-100 text-rose-700'; }
            
            $stats['difficulty_label'] = $difficulty;
            $stats['difficulty_badge'] = $badgeColor;
            $stats['difficulty_index'] = round($p * 100); 
            
            return (object) $stats;
        });
        
        return view('cbt.analysis_pdf', compact('exam', 'analysis', 'totalStudents'));
    }

    /**
     * Berikan Penilaian (Grade) Manual pada Soal Essay via AJAX
     */
    public function gradeEssay(Request $request)
    {
        $request->validate([
            'answer_id' => 'required|integer',
            'score' => 'required|numeric|min:0',
        ]);

        $answer = DB::table('cbt_student_answers')->where('id', $request->answer_id)->first();
        if (!$answer) return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);

        $question = DB::table('cbt_questions')->where('id', $answer->cbt_question_id)->first();
        $maxScore = $question->score_weight ?? 100;

        if ($request->score > $maxScore) {
            return response()->json(['status' => 'error', 'message' => "Nilai max: $maxScore"], 422);
        }

        DB::table('cbt_student_answers')->where('id', $request->answer_id)->update([
            'score' => $request->score,
            'is_correct' => $request->score > 0
        ]);

        // Kalkulasi ulang total score siswa (skala 0 - 100)
        $sessionId = (int) $answer->cbt_student_exam_id;
        $exam = DB::table('cbt_exams')->where('id', $question->cbt_exam_id)->first();
        $newTotalScore = app(\App\Services\CbtScoringService::class)->recalculateSessionTotal($sessionId, $exam);

        return response()->json(['status' => 'success', 'message' => 'Nilai tersimpan', 'new_total' => $newTotalScore]);
    }

    /**
     * Post Nilai CBT ke Gradebook LMS (Buku Nilai Utama)
     */
    public function syncToGradebook(Request $request, $id)
    {
        $exam = CbtExam::findOrFail($id);
        
        $subject = Subject::where('name', $exam->subject_name)->first();
        if (!$subject) {
            return back()->with('error', 'Gagal Post Nilai: Mata Pelajaran "' . $exam->subject_name . '" tidak ditemukan di data Master LMS. Pastikan namanya sama persis.');
        }

        $results = $this->getRecapData($id);
        
        if ($results->isEmpty()) {
            return back()->with('warning', 'Belum ada siswa yang menyelesaikan ujian ini, tidak ada nilai yang diposting.');
        }

        $successCount = 0;
        $groupedByClass = $results->groupBy('class_id');

        DB::beginTransaction();
        try {
            foreach ($groupedByClass as $classId => $studentResults) {
                if (!$classId) continue; 

                $assignment = LmsAssignment::updateOrCreate(
                    [
                        'class_id' => $classId,
                        'subject_id' => $subject->id,
                        'title' => $exam->title, 
                        'assignment_type' => 'quiz', 
                    ],
                    [
                        'description' => 'Nilai otomatis diposting dari hasil Ujian CBT.',                       
                        'teacher_id' => Auth::id(),
                        'deadline' => $exam->end_time, 
                    ]
                );

                foreach ($studentResults as $res) {
                    LmsSubmission::updateOrCreate(
                        [
                            'assignment_id' => $assignment->id,
                            'student_id' => $res->student_id,
                        ],
                        [
                            'grade' => $res->total_score,
                            'status' => 'graded', 
                            'submitted_at' => now(),
                        ]
                    );
                    $successCount++;
                }
            }
            DB::commit();

            if ($successCount > 0) {
                return back()->with('success', "Berhasil memposting $successCount nilai siswa ke Rekap Nilai LMS!");
            }
            
            return back()->with('warning', 'Tidak ada data valid yang bisa diposting (Pastikan data siswa memiliki kelas).');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem saat memposting nilai: ' . $e->getMessage());
        }
    }

    /**
     * Logika Internal Ambil Data Rekap (Private)
     */
    private function getRecapData($exam_id) 
    {
        $selects = [
            'cbt_student_exams.id as session_id',
            'cbt_student_exams.student_id',
            'cbt_student_exams.total_score', 
            'students.name as student_name',
            'students.student_id as student_nisn',
            'students.class_id', 
            'classes.name as class_name'
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('cbt_student_exams', 'attempt_count')) {
            $selects[] = 'cbt_student_exams.attempt_count';
        }

        $results = DB::table('cbt_student_exams')
            ->join('students', 'cbt_student_exams.student_id', '=', 'students.id')
            ->leftJoin('classes', 'students.class_id', '=', 'classes.id')
            ->where('cbt_student_exams.cbt_exam_id', $exam_id)
            ->where('cbt_student_exams.status', 'finished') 
            ->select($selects)
            ->orderBy('cbt_student_exams.total_score', 'desc')
            ->get();

        $exam = CbtExam::findOrFail($exam_id);
        $scoringService = app(\App\Services\CbtScoringService::class);

        foreach ($results as $row) {
            $correctCount = 0;
            $rawScore = 0.0;

            $answers = DB::table('cbt_student_answers')
                ->join('cbt_questions', 'cbt_student_answers.cbt_question_id', '=', 'cbt_questions.id')
                ->where('cbt_student_answers.cbt_student_exam_id', $row->session_id)
                ->select(
                    'cbt_student_answers.*',
                    'cbt_questions.question_type',
                    'cbt_questions.options',
                    'cbt_questions.correct_answer as key_answer',
                    'cbt_questions.correct_answer',
                    'cbt_questions.score_weight'
                )
                ->get();

            foreach ($answers as $ans) {
                if (!is_null($ans->score)) {
                    $itemScore = (float) $ans->score;
                    $isCorrect = (bool) $ans->is_correct || ($itemScore > 0);
                } else {
                    $scored = $scoringService->scoreQuestion($ans, $ans->answer);
                    $itemScore = $scored['score'];
                    $isCorrect = $scored['is_correct'] || ($itemScore > 0);
                }

                $rawScore += $itemScore;
                if ($isCorrect) {
                    $correctCount++;
                }
            }

            $maxWeight = $scoringService->getMaxPossibleWeight($exam, (int) $row->session_id);
            $row->correct_answers = $correctCount;
            $row->wrong_answers = $answers->count() - $correctCount;
            $row->total_score = $scoringService->normalizeScore($rawScore, $maxWeight);
        }

        return $results;
    }
}