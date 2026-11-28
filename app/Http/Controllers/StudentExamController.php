<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    // FUNGSI HELPER: Memastikan kecocokan tingkat kelas, mendukung tingkat spesifik ("7", "8", "9") maupun "Umum" / "Semua Tingkat"
    private function checkClassMatch($className, $examLevel) {
        if (empty($examLevel) || in_array(strtolower(trim($examLevel)), ['umum', 'all', 'semua', 'semua tingkat'])) {
            return true; // Jika level dikosongkan atau diset Umum = Ujian Umum untuk semua siswa
        }
        
        // Regex: Harus diawali (^) level ujian, dan karakter berikutnya BUKAN angka (?![0-9])
        $pattern = '/^' . preg_quote(trim($examLevel), '/') . '(?![0-9])/i';
        return (bool) preg_match($pattern, trim($className));
    }

    public function index()
    {
        $student = Auth::guard('student')->user();
        $className = $student->schoolClass->name ?? '';

        $allExams = CbtExam::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $exams = $allExams->filter(function($exam) use ($className) {
            return $this->checkClassMatch($className, $exam->class_level);
        });

        // PERBAIKAN TIMEZONE: Pastikan menggunakan timezone aplikasi
        $now = Carbon::now(config('app.timezone')); 

        foreach($exams as $exam) {
            $session = CbtStudentExam::where('student_id', $this->getStudentId())
                ->where('cbt_exam_id', $exam->id)
                ->first();
            
            // PERBAIKAN TIMEZONE
            $startTime = Carbon::parse($exam->start_time)->timezone(config('app.timezone'));
            $endTime = $exam->end_time ? Carbon::parse($exam->end_time)->timezone(config('app.timezone')) : null;

            if ($session) {
                $exam->student_status = $session->status;
            } else {
                if ($now->lessThan($startTime)) {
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
        $className = $student->schoolClass->name ?? '';
        
        if (!$this->checkClassMatch($className, $exam->class_level)) {
            return redirect()->route('student.exam.index')->with('error', 'Akses Ditolak: Ujian ini bukan untuk tingkat kelas Anda.');
        }

        // PERBAIKAN TIMEZONE
        $now = Carbon::now(config('app.timezone'));
        $startTime = Carbon::parse($exam->start_time)->timezone(config('app.timezone'));
        $endTime = $exam->end_time ? Carbon::parse($exam->end_time)->timezone(config('app.timezone')) : null;

        if ($now->lessThan($startTime)) {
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
        $className = $student->schoolClass->name ?? '';

        if (!$this->checkClassMatch($className, $exam->class_level)) {
            return redirect()->route('student.exam.index')->with('error', 'Akses Ditolak: Anda tidak diizinkan memulai ujian ini.');
        }

        // PERBAIKAN TIMEZONE
        $now = Carbon::now(config('app.timezone'));
        if ($now->lessThan(Carbon::parse($exam->start_time)->timezone(config('app.timezone')))) {
            return redirect()->route('student.exam.index')->with('error', 'Ujian belum dimulai. Silakan tunggu jadwalnya.');
        }

        if ($exam->token) {
            $request->validate(['token' => 'required|string']);
            if (strtoupper($request->token) !== strtoupper($exam->token)) {
                return back()->withErrors(['token' => 'Token ujian salah!']);
            }
        }

        CbtStudentExam::updateOrInsert(
            [
                'student_id' => $this->getStudentId(),
                'cbt_exam_id' => $exam->id,
            ],
            [
                'created_at' => now(),
                'status' => 'ongoing',
                'user_agent' => $request->userAgent(),
                'ip_address' => $request->ip()
            ]
        );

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

        // Ambil soal
        // PENTING: correct_answer hanya diambil sementara untuk menghitung max_select soal kompleks, lalu di-unset sebelum ke view
        $query = CbtQuestion::where('cbt_exam_id', $exam_id)
            ->select('id', 'question_text', 'question_image', 'audio_path', 'audio_play_limit', 'options', 'question_type', 'correct_answer');

        if ($exam->randomize_questions) {
            $query->inRandomOrder($session->id);
        } else {
            $query->orderBy('id', 'asc');
        }

        // Jika guru menyetel limit soal (misal 40), potong soalnya!
        if (isset($exam->question_limit) && $exam->question_limit > 0) {
            $query->take($exam->question_limit);
        }

        $questions = $query->get();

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
        $session = CbtStudentExam::where('student_id', $this->getStudentId())
            ->where('cbt_exam_id', $exam_id)
            ->where('status', 'ongoing')
            ->first();

        if ($session) {
            $exam = CbtExam::find($exam_id);
            
            // --- LOGIKA 75% WAKTU DINAMIS (Bypass jika forced/pelanggaran) ---
            if (!$request->has('forced')) {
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
                    return redirect()->route('student.exam.run', $exam_id)
                        ->with('error', 'Anda baru bisa menyelesaikan ujian setelah melewati 75% waktu pengerjaan. Sisa waktu tunggu: ' . ($remainingMin > 0 ? $remainingMin . ' menit' : $remainingSec . ' detik') . ' lagi.');
                }
            }
            // --- AKHIR LOGIKA 75% ---

            return $this->finishProcess($session, $exam);
        }

        return redirect()->route('student.exam.index');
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

            // Ambil pesan siaran proktor (broadcast maupun direct) yang belum dibaca
            $messages = CbtMessage::where('cbt_exam_id', $session->cbt_exam_id)
                ->where(function($q) use ($session) {
                    $q->whereNull('student_id')
                      ->orWhere('student_id', $session->student_id);
                })
                ->where('is_read', false)
                ->orderBy('created_at', 'asc')
                ->get();

            return response()->json([
                'status' => 'success',
                'messages' => $messages
            ]);
        }

        return response()->json(['status' => 'error'], 404);
    }

    public function markMessageRead(Request $request)
    {
        $request->validate(['message_id' => 'required']);
        $msg = CbtMessage::find($request->message_id);
        if ($msg && $msg->student_id) {
            $msg->update(['is_read' => true]);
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
        if (!$session) return redirect()->route('student.exam.index');

        $studentAnswers = CbtStudentAnswer::where('cbt_student_exam_id', $session->id)->get();
        // Mengambil data soal lengkap termasuk question_type & kunci
        $questions = CbtQuestion::where('cbt_exam_id', $session->cbt_exam_id)->get()->keyBy('id');

        $totalScore = 0;

        foreach ($studentAnswers as $ans) {
            if (isset($questions[$ans->cbt_question_id])) {
                $q = $questions[$ans->cbt_question_id];
                                
                $type = $q->question_type ?? 'choice'; 
                $isCorrect = false;

                $studentAns = trim((string)$ans->answer);
                $correctAns = trim((string)$q->correct_answer);

                if ($type === 'choice') {
                    if (strcasecmp($studentAns, $correctAns) == 0) {
                        $isCorrect = true;
                    }
                }
                elseif ($type === 'true_false') {
                    $correctMap = json_decode($correctAns, true);
                    if (is_array($correctMap) && !empty($correctMap)) {
                        // Multi-pernyataan Benar/Salah (Model ANBK / AKM)
                        $studentMap = is_array($ans->answer) ? $ans->answer : json_decode($ans->answer, true);
                        if (!is_array($studentMap)) $studentMap = [];

                        $totalStatements = count($correctMap);
                        $correctCount = 0;
                        foreach ($correctMap as $idx => $expected) {
                            $given = $studentMap[$idx] ?? ($studentMap[(string)$idx] ?? null);
                            if ($given !== null && strcasecmp((string)$given, (string)$expected) === 0) {
                                $correctCount++;
                            }
                        }

                        $earnedScore = round($q->score_weight * ($correctCount / $totalStatements), 2);
                        if ($earnedScore > 0) {
                            $totalScore += $earnedScore;
                            $ans->score = $earnedScore;
                            $ans->is_correct = ($correctCount === $totalStatements);
                        } else {
                            $ans->score = 0;
                            $ans->is_correct = false;
                        }
                        $ans->save();
                        continue;
                    } else {
                        // Legacy single true_false ('A' atau 'B')
                        if (strcasecmp($studentAns, $correctAns) == 0) {
                            $isCorrect = true;
                        }
                    }
                }
                elseif ($type === 'complex' || $type === 'multiple_choice' || $type === 'multiple_select') {
                    // Pilihan Ganda Kompleks (Akumulasi Poin per Jawaban Benar)
                    $studentDec = is_array($ans->answer) ? $ans->answer : json_decode($ans->answer, true);
                    $correctDec = is_array($q->correct_answer) ? $q->correct_answer : json_decode($q->correct_answer, true);

                    if (!is_array($studentDec)) {
                        $studentDec = !empty($ans->answer) ? [trim((string)$ans->answer)] : [];
                    }
                    if (!is_array($correctDec)) {
                        $correctDec = !empty($q->correct_answer) ? [trim((string)$q->correct_answer)] : [];
                    }

                    $totalKeys = count($correctDec);
                    if ($totalKeys > 0) {
                        $opts = is_string($q->options) ? json_decode($q->options, true) : ($q->options ?? []);
                        $pointsPerKey = (isset($opts['points_per_answer']) && (float)$opts['points_per_answer'] > 0)
                            ? (float)$opts['points_per_answer']
                            : ($q->score_weight / $totalKeys);

                        $correctSelected = count(array_intersect($studentDec, $correctDec));
                        $wrongSelected = count(array_diff($studentDec, $correctDec));

                        // Siswa sudah dibatasi maksimal centang di UI, sehingga yang dihitung hanya pilihan yang benar
                        $earnedScore = round(min($correctSelected, $totalKeys) * $pointsPerKey, 2);

                        if ($earnedScore > 0) {
                            $totalScore += $earnedScore;
                            $ans->score = $earnedScore;
                            $ans->is_correct = ($correctSelected === $totalKeys && $wrongSelected === 0);
                        } else {
                            $ans->score = 0;
                            $ans->is_correct = false;
                        }
                        $ans->save();
                        continue; // Lewati block bawah karena sudah dinilai secara proporsional
                    }
                }
                elseif ($type === 'matching') {                         // matching
                    $keyMap = json_decode($correctAns, true) ?? [];
                    $studentMap = json_decode($studentAns, true) ?? [];
                    
                    if (is_array($keyMap)) ksort($keyMap);
                    if (is_array($studentMap)) ksort($studentMap);

                    if (!empty($keyMap) && $keyMap == $studentMap) {
                        $isCorrect = true;
                    }
                }
                elseif ($type === 'essay') {                            // essai    
                    if (!empty($correctAns) && strcasecmp($studentAns, $correctAns) == 0) {
                        $isCorrect = true;
                    }
                }

                if ($isCorrect) {
                    $totalScore += $q->score_weight;
                    $ans->score = $q->score_weight;
                    $ans->is_correct = true;
                    $ans->save();
                } else {
                    $ans->score = 0;
                    $ans->is_correct = false;
                    $ans->save();
                }
            }
        }

        $session->update([
            'status' => 'finished',
            'total_score' => $totalScore,
            'finished_at' => now()
        ]);

        return redirect()->route('student.exam.index')->with('success', 'Ujian selesai dikerjakan.');
    }
}