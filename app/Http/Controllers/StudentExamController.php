<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use App\Models\CbtExam;
use App\Models\CbtStudentExam;
use App\Models\CbtStudentAnswer;
use App\Models\CbtQuestion;
use App\Models\CbtMessage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log; // PERBAIKAN: Tambahkan Log untuk merekam error

class StudentExamController extends Controller
{
    private function getStudentId() {
        return Auth::guard('student')->id();
    }

    // FUNGSI HELPER: Memastikan kecocokan tingkat kelas secara konsisten dengan Portal Siswa
    // Mendukung tingkat spesifik ("7", "8", "9", "Kelas 7"), nama kelas ("7A", "Kelas 7A"), maupun "Umum" / "Semua Tingkat"
    private function checkClassMatch($className, $examLevel, $schoolLevel = null) {
        if (empty($examLevel) || in_array(strtolower(trim($examLevel)), ['umum', 'all', 'semua', 'semua tingkat'])) {
            return true; // Jika level dikosongkan atau diset Umum = Ujian Umum untuk semua siswa
        }

        $examLevelTrim = trim((string) $examLevel);
        $classNameTrim = trim((string) $className);
        $schoolLevelTrim = trim((string) ($schoolLevel ?? ''));

        // Jika data kelas siswa belum terpasang, ikuti perilaku Portal (tetap tampilkan)
        if ($classNameTrim === '' && $schoolLevelTrim === '') {
            return true;
        }

        // 1. Cocokkan langsung dengan kolom level pada schoolClass (jika ada)
        if ($schoolLevelTrim !== '' && strcasecmp($schoolLevelTrim, $examLevelTrim) === 0) {
            return true;
        }

        // 2. Cocokkan awal nama kelas (misal examLevel "7" dengan className "7A")
        if ($classNameTrim !== '') {
            $pattern = '/^' . preg_quote($examLevelTrim, '/') . '(?![0-9])/i';
            if ((bool) preg_match($pattern, $classNameTrim)) {
                return true;
            }
        }

        // 3. Ekstrak angka tingkat kelas (selaras dengan filter_var FILTER_SANITIZE_NUMBER_INT di Portal)
        $examNum = preg_replace('/[^0-9]/', '', $examLevelTrim);
        $studentNum = $schoolLevelTrim !== ''
            ? preg_replace('/[^0-9]/', '', $schoolLevelTrim)
            : preg_replace('/[^0-9]/', '', $classNameTrim);

        if ($examNum !== '' && $studentNum !== '') {
            return $examNum === $studentNum;
        }

        return false;
    }

    public function index()
    {
        $student = Auth::guard('student')->user();
        $student->loadMissing('schoolClass');
        $className = $student->schoolClass->name ?? '';
        $schoolLevel = $student->schoolClass->level ?? null;

        $allExams = CbtExam::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $exams = $allExams->filter(function($exam) use ($className, $schoolLevel) {
            return $this->checkClassMatch($className, $exam->class_level, $schoolLevel);
        });

        // Ambil seluruh sesi ujian siswa dalam 1 query (menghindari N+1 di dalam loop)
        $sessions = CbtStudentExam::where('student_id', $this->getStudentId())
            ->whereIn('cbt_exam_id', $exams->pluck('id'))
            ->get()
            ->keyBy('cbt_exam_id');

        // PERBAIKAN TIMEZONE: Pastikan menggunakan timezone aplikasi
        $now = Carbon::now(config('app.timezone')); 

        foreach($exams as $exam) {
            $session = $sessions->get($exam->id);
            
            // PERBAIKAN TIMEZONE & NULL start_time (selaras dengan Portal)
            $startTime = $exam->start_time ? Carbon::parse($exam->start_time)->timezone(config('app.timezone')) : null;
            $endTime = $exam->end_time ? Carbon::parse($exam->end_time)->timezone(config('app.timezone')) : null;

            if ($session) {
                $exam->student_status = $session->status;
            } else {
                if ($startTime && $now->lessThan($startTime)) {
                    $exam->student_status = 'upcoming';
                } 
                elseif ($endTime && $now->greaterThan($endTime)) {
                    $exam->student_status = 'finished'; 
                } 
                else {
                    $exam->student_status = 'open';
                }
            }
            
            $exam->session_id = $session ? $session->id : null;
            $exam->student_score = $session ? $session->total_score : 0;
        }

        return view('cbt.student.index', compact('exams'));
    }

    public function showStart($exam_id)
    {
        $exam = CbtExam::findOrFail($exam_id);
        $student = Auth::guard('student')->user();
        $student->loadMissing('schoolClass');
        $className = $student->schoolClass->name ?? '';
        $schoolLevel = $student->schoolClass->level ?? null;
        
        if (!$this->checkClassMatch($className, $exam->class_level, $schoolLevel)) {
            return redirect()->route('student.exam.index')->with('error', 'Akses Ditolak: Ujian ini bukan untuk tingkat kelas Anda.');
        }

        // PERBAIKAN TIMEZONE & NULL start_time
        $now = Carbon::now(config('app.timezone'));
        $startTime = $exam->start_time ? Carbon::parse($exam->start_time)->timezone(config('app.timezone')) : null;
        $endTime = $exam->end_time ? Carbon::parse($exam->end_time)->timezone(config('app.timezone')) : null;

        if ($startTime && $now->lessThan($startTime)) {
            return redirect()->route('student.exam.index')->with('error', 'Akses Ditolak: Waktu ujian belum dimulai.');
        }
        if ($endTime && $now->greaterThan($endTime)) {
            return redirect()->route('student.exam.index')->with('error', 'Akses Ditolak: Waktu ujian sudah berakhir.');
        }

        $existingSession = CbtStudentExam::where('student_id', $this->getStudentId())
            ->where('cbt_exam_id', $exam_id)
            ->first();

        if ($existingSession && $existingSession->status == 'finished') {
            return redirect()->route('student.exam.index')->with('error', 'Anda sudah menyelesaikan ujian ini.');
        }

        if ($existingSession && $existingSession->status == 'ongoing') {
            return redirect()->route('student.exam.run', $exam_id);
        }

        return view('cbt.student.start_confirmation', compact('exam'));
    }

    public function start(Request $request, $exam_id)
    {
        $exam = CbtExam::findOrFail($exam_id);
        $student = Auth::guard('student')->user();
        $student->loadMissing('schoolClass');
        $className = $student->schoolClass->name ?? '';
        $schoolLevel = $student->schoolClass->level ?? null;

        if (!$this->checkClassMatch($className, $exam->class_level, $schoolLevel)) {
            return redirect()->route('student.exam.index')->with('error', 'Akses Ditolak: Anda tidak diizinkan memulai ujian ini.');
        }

        // PERBAIKAN TIMEZONE & NULL start_time
        $now = Carbon::now(config('app.timezone'));
        $startTime = $exam->start_time ? Carbon::parse($exam->start_time)->timezone(config('app.timezone')) : null;
        if ($startTime && $now->lessThan($startTime)) {
            return redirect()->route('student.exam.index')->with('error', 'Ujian belum dimulai. Silakan tunggu jadwalnya.');
        }

        if ($exam->token) {
            $request->validate(['token' => 'required|string']);
            if (strtoupper($request->token) !== strtoupper($exam->token)) {
                return back()->withErrors(['token' => 'Token ujian salah!']);
            }
        }

        $studentId = $this->getStudentId();
        $alreadyFinished = DB::transaction(function () use ($studentId, $exam, $request) {
            $existingSession = CbtStudentExam::where('student_id', $studentId)
                ->where('cbt_exam_id', $exam->id)
                ->lockForUpdate()
                ->first();

            if ($existingSession) {
                return $existingSession->status === 'finished';
            }

            CbtStudentExam::create([
                'student_id' => $studentId,
                'cbt_exam_id' => $exam->id,
                'status' => 'ongoing',
                'user_agent' => $request->userAgent(),
                'ip_address' => $request->ip(),
            ]);

            return false;
        });

        if ($alreadyFinished) {
            return redirect()->route('student.exam.index')->with('error', 'Anda sudah menyelesaikan ujian ini.');
        }

        return redirect()->route('student.exam.run', $exam->id);
    }

    public function run($exam_id)
    {
        $exam = CbtExam::findOrFail($exam_id);
        $studentId = $this->getStudentId();
        $student = Auth::guard('student')->user();

        $session = CbtStudentExam::where('student_id', $studentId)
            ->where('cbt_exam_id', $exam_id)
            ->first();

        if (!$session || $session->status == 'finished') {
            return redirect()->route('student.exam.index');
        }

        // PERBAIKAN LOGIKA HITUNG WAKTU (Timezone & Cegah Bug End Time Null)
        $now = Carbon::now(config('app.timezone'));
        $startTime = Carbon::parse($session->created_at)->timezone(config('app.timezone'));
        
        // Fallback aman jika admin lupa isi durasi atau isinya 0
        $duration = $exam->duration_minutes > 0 ? $exam->duration_minutes : 120;
        $extraTime = (int) ($session->extra_time_minutes ?? 0);
        $endTimeByDuration = $startTime->copy()->addMinutes($duration + $extraTime);
        
        if (!empty($exam->end_time)) {
            $endTimeBySchedule = Carbon::parse($exam->end_time)->timezone(config('app.timezone'))->addMinutes($extraTime);
            // Ambil waktu mana yang lebih dulu habis (Durasi vs Jadwal)
            $finalEndTime = $endTimeByDuration->lessThan($endTimeBySchedule) ? $endTimeByDuration : $endTimeBySchedule;
        } else {
            // Jika jadwal bersifat open (tidak ada batas akhir), maka murni pakai durasi
            $finalEndTime = $endTimeByDuration;
        }
        
        $timeLeft = $now->diffInSeconds($finalEndTime, false);
        
        // DURASI EFEKTIF: Waktu asli (dalam detik) yang siswa dapatkan (Penting untuk perhitungan 75%)
        $effectiveDuration = $startTime->diffInSeconds($finalEndTime);

        if ($timeLeft <= 0) {
            return $this->finishProcess($session, $exam);
        }

        // Ambil soal dari cache (5 menit) untuk menekan beban query MySQL saat ratusan siswa masuk bersamaan
        // PENTING: correct_answer hanya diambil sementara untuk menghitung max_select soal kompleks, lalu di-unset sebelum ke view
        $cachedQuestions = Cache::remember("cbt_exam_questions_{$exam_id}", 300, function () use ($exam_id) {
            return CbtQuestion::where('cbt_exam_id', $exam_id)
                ->select('id', 'question_text', 'question_image', 'audio_path', 'audio_play_limit', 'options', 'question_type', 'correct_answer')
                ->orderBy('id', 'asc')
                ->get();
        });

        // Clone model agar mutasi per-siswa (saved_answer / unset correct_answer) tidak memengaruhi cache
        $questions = $cachedQuestions->map(fn ($q) => clone $q);

        if ($exam->randomize_questions) {
            $seed = (int) $session->id;
            $questions = $questions->sortBy(fn ($q) => crc32($seed . '_' . $q->id))->values();
        }

        // Jika guru menyetel limit soal (misal 40), potong soalnya!
        if (isset($exam->question_limit) && $exam->question_limit > 0) {
            $questions = $questions->take((int) $exam->question_limit)->values();
        }

        $savedAnswers = CbtStudentAnswer::where('cbt_student_exam_id', $session->id)
            ->pluck('answer', 'cbt_question_id');

        $questions->transform(function ($q) use ($savedAnswers) {
            $opts = is_string($q->options) ? json_decode($q->options, true) : $q->options;
            $q->options = $opts; 
                        
            $saved = $savedAnswers[$q->id] ?? null;
                      
            if (($q->question_type === 'matching' || $q->question_type === 'complex' || $q->question_type === 'multiple_choice' || $q->question_type === 'true_false') && $saved && is_string($saved)) {
                $decoded = json_decode($saved, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $saved = $decoded;
                }
            }
            
            // Jaga-jaga: Jika tipe soal adalah 'choice' tapi semua opsi kosong, otomatis perlakukan sebagai 'essay'
            if ($q->question_type === 'choice' || empty($q->question_type)) {
                $hasValidOpt = false;
                if (is_array($opts)) {
                    foreach ($opts as $k => $v) {
                        if (!str_starts_with($k, 'image_') && !empty(trim((string)$v))) {
                            $hasValidOpt = true;
                            break;
                        }
                        if (str_starts_with($k, 'image_') && !empty($v)) {
                            $hasValidOpt = true;
                            break;
                        }
                    }
                }
                if (!$hasValidOpt) {
                    $q->question_type = 'essay';
                }
            }

            if ($q->question_type === 'complex' || $q->question_type === 'multiple_choice' || $q->question_type === 'multiple_select') {
                $correctDec = is_array($q->correct_answer) ? $q->correct_answer : json_decode((string)$q->correct_answer, true);
                if (!is_array($correctDec)) {
                    $correctDec = !empty($q->correct_answer) ? [trim((string)$q->correct_answer)] : [];
                }
                $q->max_select = count($correctDec) > 0 ? count($correctDec) : null;
            }

            // Wajib hapus correct_answer agar tidak pernah bocor ke HTML/JS siswa
            unset($q->correct_answer);

            $q->saved_answer = $saved;
            return $q;
        });       

        $sessionId = $session->id;
        $violationCount = $session->violation_count ?? 0;
        
        return view('cbt.student.exam_runner', compact('exam', 'questions', 'timeLeft', 'effectiveDuration', 'sessionId', 'student', 'violationCount'));
    }

    public function saveAnswer(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
            'question_id' => 'required',
            'answer' => 'nullable' 
        ]);

        // PERBAIKAN: Gunakan Try-Catch agar tidak memutus respon jika DB Timeout/Lock
        try {
            $session = CbtStudentExam::where('id', $request->session_id)
                ->where('student_id', $this->getStudentId())
                ->first();

            if (!$session || $session->status == 'finished') {
                return response()->json(['status' => 'error', 'message' => 'Sesi tidak valid'], 403);
            }
            
            $answerToSave = is_array($request->answer) ? json_encode($request->answer) : $request->answer;
          
            CbtStudentAnswer::updateOrInsert(
                [
                    'cbt_student_exam_id' => $session->id,
                    'cbt_question_id' => $request->question_id
                ],
                [
                    'answer' => $answerToSave,                
                    'updated_at' => now()
                ]
            );

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('CBT Save Answer Error: ' . $e->getMessage()); 
            // Mengembalikan error 500 akan memicu mekanisme Abort/Offline otomatis di Javascript exam_runner
            return response()->json(['status' => 'error', 'message' => 'Database timeout / error'], 500);
        }
    }

    public function finish(Request $request, $exam_id)
    {
        $studentId = $this->getStudentId();
        $lock = Cache::lock("cbt_finish_{$studentId}_{$exam_id}", 20);

        try {
            $lock->block(5);
        } catch (\Throwable $e) {
            // Jika lock sedang dipegang oleh request finish lain yang sedang berjalan, lanjutkan pengecekan status
        }

        try {
            $session = CbtStudentExam::where('student_id', $studentId)
                ->where('cbt_exam_id', $exam_id)
                ->where('status', 'ongoing')
                ->first();

            if ($session) {
                $exam = CbtExam::find($exam_id);
                
                // --- LOGIKA 75% WAKTU DINAMIS (Bypass jika forced/pelanggaran) ---
                if (!$request->boolean('forced')) {
                    // PERBAIKAN TIMEZONE
                    $now = Carbon::now(config('app.timezone'));
                    $startTime = Carbon::parse($session->created_at)->timezone(config('app.timezone'));
                    
                    // Kalkulasi ulang batas waktu sesungguhnya
                    $duration = $exam->duration_minutes > 0 ? $exam->duration_minutes : 120;
                    $extraTime = (int) ($session->extra_time_minutes ?? 0);
                    $endTimeByDuration = $startTime->copy()->addMinutes($duration + $extraTime);
                    
                    if (!empty($exam->end_time)) {
                        $endTimeBySchedule = Carbon::parse($exam->end_time)->timezone(config('app.timezone'))->addMinutes($extraTime);
                        $finalEndTime = $endTimeByDuration->lessThan($endTimeBySchedule) ? $endTimeByDuration : $endTimeBySchedule;
                    } else {
                        $finalEndTime = $endTimeByDuration;
                    }

                    // Hitung durasi EFEKTIF (detik) yang dimiliki siswa, lalu ambil 75%-nya
                    $effectiveDurationSeconds = $startTime->diffInSeconds($finalEndTime);
                    $secondsElapsed = $startTime->diffInSeconds($now);
                    
                    // Syarat: Siswa WAJIB mengerjakan 75% dari waktu yang tersedia bagi mereka
                    // Diberikan toleransi 30 detik untuk toleransi sinkronisasi clock client-server
                    $minimumSecondsRequired = ($effectiveDurationSeconds * 0.75) - 30;

                    // Mencegah error jika minimumSecondsRequired <= 0 (ujian tanpa batas waktu)
                    if ($minimumSecondsRequired > 0 && $secondsElapsed < $minimumSecondsRequired) {
                        $remainingSec = ceil($minimumSecondsRequired - $secondsElapsed);
                        $remainingMin = ceil($remainingSec / 60);
                        $msg = 'Anda baru bisa menyelesaikan ujian setelah melewati 75% waktu pengerjaan. Sisa waktu tunggu: ' . ($remainingMin > 0 ? $remainingMin . ' menit' : $remainingSec . ' detik') . ' lagi.';
                        if ($request->expectsJson()) {
                            return response()->json(['status' => 'error', 'message' => $msg], 422);
                        }
                        return redirect()->route('student.exam.run', $exam_id)->with('error', $msg);
                    }
                }
                // --- AKHIR LOGIKA 75% ---

                // Simpan sisa jawaban yang belum sempat tersinkron secara batch (1 SELECT + 1 INSERT + update yang berubah saja)
                $pendingAnswers = $request->input('pending_answers');
                if (is_string($pendingAnswers)) {
                    $pendingAnswers = json_decode($pendingAnswers, true);
                }
                if (is_array($pendingAnswers) && !empty($pendingAnswers)) {
                    $now = now();
                    $normalized = [];
                    foreach ($pendingAnswers as $questionId => $ansValue) {
                        $qId = (int) $questionId;
                        if ($qId <= 0) {
                            continue;
                        }
                        $normalized[$qId] = is_array($ansValue) ? json_encode($ansValue) : (string) $ansValue;
                    }

                    if (!empty($normalized)) {
                        DB::transaction(function () use ($normalized, $session, $now) {
                            $existing = DB::table('cbt_student_answers')
                                ->where('cbt_student_exam_id', $session->id)
                                ->whereIn('cbt_question_id', array_keys($normalized))
                                ->get(['id', 'cbt_question_id', 'answer'])
                                ->keyBy('cbt_question_id');

                            $toInsert = [];
                            foreach ($normalized as $qId => $answerStr) {
                                if (!isset($existing[$qId])) {
                                    $toInsert[] = [
                                        'cbt_student_exam_id' => $session->id,
                                        'cbt_question_id' => $qId,
                                        'answer' => $answerStr,
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ];
                                } elseif ((string) $existing[$qId]->answer !== $answerStr) {
                                    DB::table('cbt_student_answers')
                                        ->where('id', $existing[$qId]->id)
                                        ->update([
                                            'answer' => $answerStr,
                                            'updated_at' => $now,
                                        ]);
                                }
                            }

                            if (!empty($toInsert)) {
                                DB::table('cbt_student_answers')->insert($toInsert);
                            }
                        });
                    }
                }

                return $this->finishProcess($session, $exam);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'redirect' => route('student.exam.index'),
                ]);
            }

            return redirect()->route('student.exam.index');
        } catch (\Throwable $e) {
            Log::error('CBT Finish Error: ' . $e->getMessage(), [
                'student_id' => $studentId,
                'exam_id' => $exam_id,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi gangguan sementara saat menyimpan hasil ujian. Silakan coba kirim ulang.',
                ], 500);
            }

            return redirect()->route('student.exam.run', $exam_id)
                ->with('error', 'Terjadi gangguan sementara saat menyimpan hasil ujian. Silakan coba lagi.');
        } finally {
            optional($lock)->release();
        }
    }

    public function logViolation(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
        ]);

        $session = CbtStudentExam::where('id', $request->session_id)
            ->where('student_id', $this->getStudentId())
            ->where('status', 'ongoing')
            ->first();

        if ($session) {
            $session->increment('violation_count');
            return response()->json([
                'status' => 'success',
                'violation_count' => (int) $session->violation_count
            ]);
        }

        return response()->json(['status' => 'error'], 404);
    }

    public function ping(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
            'latency_ms' => 'nullable|integer'
        ]);

        $session = CbtStudentExam::where('id', $request->session_id)
            ->where('student_id', $this->getStudentId())
            ->where('status', 'ongoing')
            ->first();

        if ($session) {
            $session->update([
                'latency_ms' => $request->latency_ms ?? 50,
                'last_seen_at' => now(),
            ]);

            // Ambil pesan siaran proktor (broadcast maupun direct) yang belum dibaca oleh siswa ini
            $readBroadcastKey = "cbt_read_broadcasts_{$session->cbt_exam_id}_{$session->student_id}";
            $readBroadcastIds = Cache::get($readBroadcastKey, []);

            $messages = CbtMessage::where('cbt_exam_id', $session->cbt_exam_id)
                ->where(function($q) use ($session) {
                    $q->whereNull('student_id')
                      ->orWhere('student_id', $session->student_id);
                })
                ->where('is_read', false)
                ->when(!empty($readBroadcastIds), function ($q) use ($readBroadcastIds) {
                    $q->where(function ($sub) use ($readBroadcastIds) {
                        $sub->whereNotNull('student_id')
                            ->orWhereNotIn('id', $readBroadcastIds);
                    });
                })
                ->orderBy('created_at', 'asc')
                ->get();

            return response()->json([
                'status' => 'success',
                'messages' => $messages,
                'csrf_token' => csrf_token(),
            ]);
        }

        return response()->json(['status' => 'error'], 404);
    }

    public function csrfToken()
    {
        return response()->json([
            'csrf_token' => csrf_token(),
        ]);
    }

    public function markMessageRead(Request $request)
    {
        $request->validate(['message_id' => 'required']);
        $msg = CbtMessage::find($request->message_id);
        $studentId = $this->getStudentId();

        if ($msg) {
            if ($msg->student_id) {
                $msg->update(['is_read' => true]);
            } elseif ($studentId) {
                $readBroadcastKey = "cbt_read_broadcasts_{$msg->cbt_exam_id}_{$studentId}";
                $readIds = Cache::get($readBroadcastKey, []);
                if (!in_array($msg->id, $readIds)) {
                    $readIds[] = $msg->id;
                    Cache::put($readBroadcastKey, $readIds, now()->addHours(12));
                }
            }
        }
        return response()->json(['status' => 'success']);
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
            'photo' => 'required|string',
        ]);

        $session = CbtStudentExam::where('id', $request->session_id)
            ->where('student_id', $this->getStudentId())
            ->where('status', 'ongoing')
            ->first();

        if (!$session || $session->status == 'finished') {
            return response()->json(['status' => 'error'], 403);
        }

        try {
            $imageData = $request->photo;
            $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $fileName = 'proctoring/' . $session->cbt_exam_id . '/' . $session->student_id . '_' . time() . '.jpg';
            Storage::disk('public')->put($fileName, base64_decode($imageData));

            DB::table('cbt_exam_photos')->insert([
                'cbt_student_exam_id' => $session->id,
                'photo_path' => $fileName,
                'captured_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    private function finishProcess($session, $exam)
    {
        if (!$session) {
            if (request()->expectsJson()) {
                return response()->json(['status' => 'success', 'redirect' => route('student.exam.index')]);
            }
            return redirect()->route('student.exam.index');
        }

        app(\App\Services\CbtScoringService::class)->gradeAndFinishSession($session, $exam);

        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Ujian selesai dikerjakan.',
                'redirect' => route('student.exam.index'),
            ]);
        }

        return redirect()->route('student.exam.index')->with('success', 'Ujian selesai dikerjakan.');
    }
}