<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSiswa;
use App\Models\RamadanLog;
use App\Models\RamadanSetting;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentHabit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RamadanLogController extends Controller
{
    // KONSTANTA FALLBACK (dipertahankan agar modul lain tetap kompatibel)
    const RAMADAN_START_DATE = '2026-02-19';
    const FILL_START_TIME = '00:00';
    const FILL_END_TIME = '23:59';

    public const DEFAULT_GOOD_DEEDS = [
        'Sedekah / Infaq',
        'Membantu orang tua',
        'Berbagi takjil / makanan',
        'Menjaga kebersihan / lingkungan',
        'Menjenguk / mendoakan sesama',
    ];

    public const DEFAULT_SCHOOL_ACTIVITIES = [
        'Pesantren Kilat / Sanlat',
        'Tadarus Pagi Sekolah',
        'Kultum / Ceramah Sekolah',
        'Shalat Berjamaah di Sekolah',
        'Bakti Sosial Sekolah',
    ];

    /**
     * Ambil pengaturan Ramadhan aktif dari database (ter-cache).
     */
    public static function getSetting(): RamadanSetting
    {
        return RamadanSetting::current();
    }

    /**
     * Ambil tanggal mulai Ramadhan dinamis dari pengaturan Admin.
     */
    public static function getStartDate(): string
    {
        $setting = self::getSetting();

        return $setting->start_date ? $setting->start_date->toDateString() : self::RAMADAN_START_DATE;
    }

    private function getRamadanDay($date): int
    {
        $start = Carbon::parse(self::getStartDate(), 'Asia/Jakarta')->startOfDay();
        $current = Carbon::parse($date, 'Asia/Jakarta')->startOfDay();
        if ($current->lt($start)) {
            return 0;
        }

        return (int) $start->diffInDays($current) + 1;
    }

    /**
     * Hitung ulang total poin Ramadhan siswa berdasarkan bobot yang diatur Admin.
     */
    private function syncStudentPoints($studentId): int
    {
        $setting = self::getSetting();
        $logs = RamadanLog::where('student_id', $studentId)->get();
        $totalPoints = 0;

        foreach ($logs as $log) {
            $prayers = is_array($log->prayers) ? $log->prayers : [];
            $modes = is_array($log->prayer_modes) ? $log->prayer_modes : [];
            $sunnahs = is_array($log->sunnah_deeds) ? $log->sunnah_deeds : [];
            $goodDeeds = is_array($log->good_deeds) ? array_filter($log->good_deeds) : [];
            $schoolActs = is_array($log->school_activities) ? array_filter($log->school_activities) : [];

            if (!$log->is_exempt) {
                if ($log->is_fasting) {
                    $totalPoints += (int) $setting->point_fasting;
                }

                foreach (['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $p) {
                    if (!empty($prayers[$p])) {
                        $mode = $modes[$p] ?? 'sendiri';
                        $totalPoints += $mode === 'jamaah'
                            ? (int) $setting->point_prayer_jamaah
                            : (int) $setting->point_prayer_alone;
                    }
                }
            }

            if (!empty($sunnahs['tarawih'])) {
                $totalPoints += (int) $setting->point_tarawih;
            }
            if (!empty($sunnahs['witir'])) {
                $totalPoints += (int) $setting->point_witir;
            }
            if (!empty($sunnahs['dhuha'])) {
                $totalPoints += (int) $setting->point_dhuha;
            }
            if (!empty($sunnahs['rawatib'])) {
                $totalPoints += (int) $setting->point_rawatib;
            }
            if (!empty($sunnahs['sedekah']) || !empty($goodDeeds)) {
                $totalPoints += (int) $setting->point_sedekah;
            }

            if (!empty($log->tadarus_surah)) {
                $totalPoints += (int) $setting->point_tadarus;
            }
            if (!empty($schoolActs)) {
                $totalPoints += (int) $setting->point_school_activity;
            }
            if (!empty($log->friday_khotib)) {
                $totalPoints += (int) $setting->point_friday;
            }
            if (!empty($log->kultum_summary)) {
                $totalPoints += (int) $setting->point_kultum;
            }
            if (!empty($log->parent_signed_at)) {
                $totalPoints += (int) $setting->point_parent_verified;
            }
        }

        Student::where('id', $studentId)->update(['ramadan_points' => $totalPoints]);

        return $totalPoints;
    }

    /**
     * Hitung ringkasan KPI untuk 1 log harian dan seluruh riwayat siswa.
     */
    private function buildDailySummary(?RamadanLog $log, string $date): array
    {
        $isFriday = Carbon::parse($date, 'Asia/Jakarta')->isFriday();
        $totalTarget = $isFriday ? 15 : 14;

        $prayerKeys = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
        $prayerDone = 0;
        $prayerJamaah = 0;
        $prayerAlone = 0;
        $tadarusDone = 0;
        $goodDeedsCount = 0;
        $schoolActsCount = 0;
        $sunnahDone = 0;
        $doneItems = 0;

        if ($log) {
            $prayers = is_array($log->prayers) ? $log->prayers : [];
            $modes = is_array($log->prayer_modes) ? $log->prayer_modes : [];
            $sunnahs = is_array($log->sunnah_deeds) ? $log->sunnah_deeds : [];
            $goodDeeds = is_array($log->good_deeds) ? array_values(array_filter($log->good_deeds)) : [];
            $schoolActs = is_array($log->school_activities) ? array_values(array_filter($log->school_activities)) : [];

            if (!$log->is_exempt) {
                if ($log->is_fasting) {
                    $doneItems++;
                }
                foreach ($prayerKeys as $p) {
                    if (!empty($prayers[$p])) {
                        $prayerDone++;
                        $doneItems++;
                        if (($modes[$p] ?? 'sendiri') === 'jamaah') {
                            $prayerJamaah++;
                        } else {
                            $prayerAlone++;
                        }
                    }
                }
            }

            foreach (['tarawih', 'witir', 'dhuha', 'rawatib'] as $s) {
                if (!empty($sunnahs[$s])) {
                    $sunnahDone++;
                    $doneItems++;
                }
            }

            $goodDeedsCount = count($goodDeeds);
            if ($goodDeedsCount === 0 && !empty($sunnahs['sedekah'])) {
                $goodDeedsCount = 1;
            }
            if ($goodDeedsCount > 0) {
                $doneItems++;
            }

            if (!empty($log->tadarus_surah)) {
                $tadarusDone = 1;
                $doneItems++;
            }

            $schoolActsCount = count($schoolActs);
            if ($schoolActsCount > 0) {
                $doneItems++;
            }

            if (!empty($log->kultum_summary)) {
                $doneItems++;
            }
            if ($isFriday && !empty($log->friday_khotib)) {
                $doneItems++;
            }
        }

        return [
            'done_items' => min($doneItems, $totalTarget),
            'total_target' => $totalTarget,
            'prayer_done' => $prayerDone,
            'prayer_jamaah' => $prayerJamaah,
            'prayer_alone' => $prayerAlone,
            'sunnah_done' => $sunnahDone,
            'tadarus_done' => $tadarusDone,
            'good_deeds_count' => $goodDeedsCount,
            'school_activities_count' => $schoolActsCount,
            'is_exempt' => (bool) optional($log)->is_exempt,
        ];
    }

    private function buildRecapSummary($allLogs, int $points): array
    {
        $totalDays = 0;
        $totalFasting = 0;
        $totalExempt = 0;
        $totalPrayerJamaah = 0;
        $totalPrayerAlone = 0;
        $totalTadarus = 0;
        $totalGoodDeeds = 0;
        $totalSchoolActivities = 0;
        $totalParentSigned = 0;

        foreach ($allLogs as $log) {
            $totalDays++;
            if ($log->is_exempt) {
                $totalExempt++;
            } else {
                if ($log->is_fasting) {
                    $totalFasting++;
                }
                $prayers = is_array($log->prayers) ? $log->prayers : [];
                $modes = is_array($log->prayer_modes) ? $log->prayer_modes : [];
                foreach (['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $p) {
                    if (!empty($prayers[$p])) {
                        if (($modes[$p] ?? 'sendiri') === 'jamaah') {
                            $totalPrayerJamaah++;
                        } else {
                            $totalPrayerAlone++;
                        }
                    }
                }
            }

            if (!empty($log->tadarus_surah)) {
                $totalTadarus++;
            }

            $goodDeeds = is_array($log->good_deeds) ? array_filter($log->good_deeds) : [];
            $sunnahs = is_array($log->sunnah_deeds) ? $log->sunnah_deeds : [];
            $totalGoodDeeds += count($goodDeeds) > 0 ? count($goodDeeds) : (!empty($sunnahs['sedekah']) ? 1 : 0);

            $schoolActs = is_array($log->school_activities) ? array_filter($log->school_activities) : [];
            $totalSchoolActivities += count($schoolActs);

            if (!empty($log->parent_signed_at)) {
                $totalParentSigned++;
            }
        }

        return [
            'total_days' => $totalDays,
            'total_fasting' => $totalFasting,
            'total_exempt' => $totalExempt,
            'total_prayer_jamaah' => $totalPrayerJamaah,
            'total_prayer_alone' => $totalPrayerAlone,
            'total_prayers' => $totalPrayerJamaah + $totalPrayerAlone,
            'total_tadarus' => $totalTadarus,
            'total_good_deeds' => $totalGoodDeeds,
            'total_school_activities' => $totalSchoolActivities,
            'total_parent_signed' => $totalParentSigned,
            'points' => $points,
        ];
    }

    public function studentIndex(Request $request)
    {
        $student = Auth::guard('student')->user();
        $studentId = $student->id;
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $setting = self::getSetting();
        $startDate = self::getStartDate();
        $totalRamadanDays = (int) ($setting->total_days ?: 30);

        $allLogs = RamadanLog::where('student_id', $studentId)
            ->orderByDesc('date')
            ->get();

        $logsByDate = $allLogs->keyBy(fn ($log) => $log->date->toDateString());
        $calendarLogs = $logsByDate->map(fn ($log) => $log->id)->toArray();

        $ramadanDay = $this->getRamadanDay($today);
        $isBeforeRamadan = Carbon::parse($today, 'Asia/Jakarta')->lt(Carbon::parse($startDate, 'Asia/Jakarta'));

        // Kontrol penuh berada di tangan Admin melalui $setting->is_open
        $isRamadanEnded = !$setting->is_open;
        $canFill = (bool) $setting->is_open;

        $topStudents = collect();
        if ($isRamadanEnded) {
            $topStudents = Student::where('ramadan_points', '>', 0)
                ->orderByDesc('ramadan_points')
                ->take(3)
                ->get();
        }

        $todayRamadanLog = RamadanLog::where('student_id', $studentId)
            ->whereDate('date', $today)
            ->first();

        $lastVerifiedLog = RamadanLog::where('student_id', $studentId)
            ->whereNotNull('teacher_verified_at')
            ->orderBy('date', 'desc')
            ->first();

        $todayHabit = StudentHabit::where('student_id', $studentId)
            ->whereDate('report_date', $today)
            ->first();

        // Integrasi hybrid absensi sekolah (Dhuha & Dhuhur)
        $schoolDhuha = AttendanceSiswa::where('student_id', $studentId)
            ->whereDate('attendance_date', $today)
            ->where('type', 'Keagamaan')
            ->where('activity', 'Dhuha')
            ->where('status', 'Hadir')
            ->exists();

        $schoolDzuhur = AttendanceSiswa::where('student_id', $studentId)
            ->whereDate('attendance_date', $today)
            ->where('type', 'Keagamaan')
            ->where('activity', 'Dhuhur')
            ->where('status', 'Hadir')
            ->exists();

        $todaySummary = $this->buildDailySummary($todayRamadanLog, $today);
        $recapSummary = $this->buildRecapSummary($allLogs, (int) ($student->ramadan_points ?? 0));

        return view('ramadan.student_index', compact(
            'todayRamadanLog',
            'today',
            'lastVerifiedLog',
            'canFill',
            'ramadanDay',
            'isBeforeRamadan',
            'startDate',
            'calendarLogs',
            'totalRamadanDays',
            'isRamadanEnded',
            'topStudents',
            'setting',
            'allLogs',
            'logsByDate',
            'todaySummary',
            'recapSummary',
            'schoolDhuha',
            'schoolDzuhur',
            'todayHabit',
            'student'
        ));
    }

    public function leaderboard()
    {
        $topStudents = Student::with('schoolClass')
            ->whereHas('schoolClass')
            ->where('ramadan_points', '>', 0)
            ->orderByDesc('ramadan_points')
            ->take(10)
            ->get();

        $topStudents->map(function ($student) {
            $student->points = $student->ramadan_points;

            return $student;
        });

        return view('ramadan.leaderboard', compact('topStudents'));
    }

    public function store(Request $request)
    {
        $studentId = Auth::guard('student')->id();
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $requestDate = $request->input('date', $today);

        $setting = self::getSetting();
        if (!$setting->is_open) {
            return redirect()->back()->with('error', 'Maaf, pengisian Jurnal Ramadhan saat ini sedang ditutup oleh Admin.');
        }

        if ($requestDate !== $today) {
            return redirect()->back()->with('error', 'Anda hanya dapat mengisi jurnal untuk hari ini.');
        }

        $request->validate([
            'exempt_reason' => 'nullable|string|max:120',
            'tadarus_surah' => 'nullable|string|max:100',
            'tadarus_ayah' => 'nullable|numeric|max:9999',
            'murojaah_surah' => 'nullable|string|max:100',
            'friday_khotib' => 'nullable|string|max:100',
            'friday_summary' => 'nullable|string|max:1000',
            'kultum_penceramah' => 'nullable|string|max:100',
            'kultum_summary' => 'nullable|string|max:1000',
            'good_deeds' => 'nullable|array',
            'good_deeds.*' => 'nullable|string|max:150',
            'good_deed_note' => 'nullable|string|max:200',
            'school_activities' => 'nullable|array',
            'school_activities.*' => 'nullable|string|max:150',
            'school_activity_note' => 'nullable|string|max:200',
        ]);

        try {
            DB::beginTransaction();

            $isExempt = $request->boolean('is_exempt');
            $exemptReason = $isExempt ? trim((string) $request->input('exempt_reason', 'Berhalangan / Uzur Syar\'i')) : null;

            // Cek absensi sekolah agar Dhuha/Dhuhur tidak tertimpa false saat sinkronisasi ke Habits
            $schoolDhuha = AttendanceSiswa::where('student_id', $studentId)
                ->whereDate('attendance_date', $today)
                ->where('type', 'Keagamaan')
                ->where('activity', 'Dhuha')
                ->where('status', 'Hadir')
                ->exists();

            $schoolDzuhur = AttendanceSiswa::where('student_id', $studentId)
                ->whereDate('attendance_date', $today)
                ->where('type', 'Keagamaan')
                ->where('activity', 'Dhuhur')
                ->where('status', 'Hadir')
                ->exists();

            $prayerKeys = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
            $prayers = [];
            $prayerModes = [];

            foreach ($prayerKeys as $p) {
                if ($isExempt) {
                    $prayers[$p] = false;
                    $prayerModes[$p] = null;
                    continue;
                }

                $modeField = 'prayer_mode_' . $p;
                if ($request->has($modeField)) {
                    $mode = strtolower(trim((string) $request->input($modeField)));
                    if (in_array($mode, ['jamaah', 'sendiri'], true)) {
                        $prayers[$p] = true;
                        $prayerModes[$p] = $mode;
                    } else {
                        $prayers[$p] = false;
                        $prayerModes[$p] = null;
                    }
                } else {
                    // Fallback kompatibilitas form lama berbasis checkbox
                    $checked = $request->boolean('prayer_' . $p);
                    $prayers[$p] = $checked;
                    $prayerModes[$p] = $checked ? 'sendiri' : null;
                }
            }

            // Pertahankan Dzuhur sekolah bila siswa tercatat hadir & tidak sedang uzur
            if (!$isExempt && $schoolDzuhur && !$prayers['dzuhur']) {
                $prayers['dzuhur'] = true;
                $prayerModes['dzuhur'] = $prayerModes['dzuhur'] ?: 'jamaah';
            }

            $goodDeeds = collect($request->input('good_deeds', []))
                ->map(fn ($v) => trim((string) $v))
                ->filter()
                ->values()
                ->toArray();
            $goodDeedNote = trim((string) $request->input('good_deed_note', ''));
            if ($goodDeedNote !== '') {
                $goodDeeds[] = $goodDeedNote;
            }
            $goodDeeds = array_values(array_unique($goodDeeds));

            $schoolActivities = collect($request->input('school_activities', []))
                ->map(fn ($v) => trim((string) $v))
                ->filter()
                ->values()
                ->toArray();
            $schoolActivityNote = trim((string) $request->input('school_activity_note', ''));
            if ($schoolActivityNote !== '') {
                $schoolActivities[] = $schoolActivityNote;
            }
            $schoolActivities = array_values(array_unique($schoolActivities));

            $dhuhaChecked = $isExempt ? false : ($schoolDhuha ? true : $request->boolean('sunnah_dhuha'));
            $sedekahChecked = $request->boolean('sunnah_sedekah') || !empty($goodDeeds);

            $logData = [
                'is_fasting' => $isExempt ? false : $request->boolean('is_fasting'),
                'is_exempt' => $isExempt,
                'exempt_reason' => $exemptReason,
                'prayers' => $prayers,
                'prayer_modes' => $prayerModes,
                'sunnah_deeds' => [
                    'tarawih' => $request->boolean('sunnah_tarawih'),
                    'witir' => $request->boolean('sunnah_witir'),
                    'dhuha' => $dhuhaChecked,
                    'rawatib' => $request->boolean('sunnah_rawatib'),
                    'sedekah' => $sedekahChecked,
                ],
                'good_deeds' => $goodDeeds,
                'school_activities' => $schoolActivities,
                'tadarus_surah' => $request->tadarus_surah,
                'tadarus_ayah' => $request->tadarus_ayah,
                'murojaah_surah' => $request->murojaah_surah,
                'kultum_penceramah' => $request->kultum_penceramah,
                'kultum_summary' => $request->kultum_summary,
            ];

            if ($request->has('friday_khotib')) {
                $logData['friday_khotib'] = $request->friday_khotib;
            }
            if ($request->has('friday_summary')) {
                $logData['friday_summary'] = $request->friday_summary;
            }

            RamadanLog::updateOrCreate(
                ['student_id' => $studentId, 'date' => $requestDate],
                $logData
            );

            // Sinkronisasi aman dua arah ke StudentHabit (tidak menghapus field habit lainnya)
            $existingHabit = StudentHabit::where('student_id', $studentId)
                ->whereDate('report_date', $requestDate)
                ->first();

            StudentHabit::updateOrCreate(
                ['student_id' => $studentId, 'report_date' => $requestDate],
                [
                    'is_udzur_syar_i' => $isExempt,
                    'prayer_subuh' => (bool) $prayers['subuh'],
                    'prayer_dzuhur' => $isExempt ? false : ($schoolDzuhur ? true : (bool) $prayers['dzuhur']),
                    'prayer_ashar' => (bool) $prayers['ashar'],
                    'prayer_maghrib' => (bool) $prayers['maghrib'],
                    'prayer_isya' => (bool) $prayers['isya'],
                    'prayer_dhuha' => $isExempt ? false : ($schoolDhuha ? true : $dhuhaChecked),
                    'odoa_surah' => $request->tadarus_surah ?: optional($existingHabit)->odoa_surah,
                    'odoa_ayat' => $request->tadarus_ayah ?: optional($existingHabit)->odoa_ayat,
                ]
            );

            $this->syncStudentPoints($studentId);

            DB::commit();

            $msg = $isExempt
                ? 'Status "Tidak Wajib Hari Ini" berhasil dicatat dan disinkronkan dengan Jurnal Kebiasaan.'
                : 'Alhamdulillah! Catatan Ramadhan berhasil disimpan dan disinkronkan dengan Jurnal Kebiasaan.';

            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Halaman Pantau Orang Tua (1: Cek & Pantau saja, 2: Tanda Tangan & Catatan).
     */
    public function parentIndex(Request $request)
    {
        if ($request->boolean('switch')) {
            session()->forget('ramadan_parent_student_id');

            return redirect()->route('ramadan.parent.index');
        }

        $setting = self::getSetting();
        $studentId = session('ramadan_parent_student_id');

        if (!$studentId && Auth::guard('student')->check()) {
            $studentId = Auth::guard('student')->id();
        }

        $student = null;
        $logs = collect();
        $selectedDate = $request->input('date', Carbon::now('Asia/Jakarta')->toDateString());
        $selectedLog = null;
        $parentSummary = null;

        if ($studentId) {
            $student = Student::with('schoolClass')->find($studentId);
            if ($student) {
                $logs = RamadanLog::where('student_id', $student->id)
                    ->orderByDesc('date')
                    ->take(35)
                    ->get();

                $selectedLog = RamadanLog::where('student_id', $student->id)
                    ->whereDate('date', $selectedDate)
                    ->first();

                $parentSummary = $this->buildRecapSummary($logs, (int) ($student->ramadan_points ?? 0));
            } else {
                session()->forget('ramadan_parent_student_id');
            }
        }

        return view('ramadan.parent_monitor', compact(
            'setting',
            'student',
            'logs',
            'selectedDate',
            'selectedLog',
            'parentSummary'
        ));
    }

    /**
     * Verifikasi identitas anak oleh Orang Tua menggunakan NISN/NIS (+ tanggal lahir jika tersedia).
     */
    public function parentLookup(Request $request)
    {
        $validated = $request->validate([
            'student_code' => 'required|string|max:50',
            'birth_date' => 'nullable|date',
        ]);

        $code = trim($validated['student_code']);

        $student = Student::with('schoolClass')
            ->where('student_id', $code)
            ->orWhere('nis', $code)
            ->orWhere('nisn', $code)
            ->first();

        if (!$student) {
            return back()->withInput()->with('error', 'Data siswa tidak ditemukan. Periksa kembali NISN atau NIS anak Anda.');
        }

        $rawDbBirthDate = $student->birth_date ?: $student->dob;
        if (!empty($rawDbBirthDate)) {
            if (empty($validated['birth_date'])) {
                return back()->withInput()->with('error', 'Masukkan tanggal lahir anak untuk memverifikasi akses orang tua.');
            }

            try {
                $dbDate = Carbon::parse($rawDbBirthDate)->toDateString();
                $inputDate = Carbon::parse($validated['birth_date'])->toDateString();
            } catch (\Throwable $e) {
                $dbDate = (string) $rawDbBirthDate;
                $inputDate = (string) $validated['birth_date'];
            }

            if ($dbDate !== $inputDate) {
                return back()->withInput()->with('error', 'Tanggal lahir tidak sesuai dengan data siswa. Silakan periksa kembali.');
            }
        }

        session(['ramadan_parent_student_id' => $student->id]);

        return redirect()->route('ramadan.parent.index')
            ->with('success', 'Berhasil membuka pantauan ibadah untuk ' . $student->name . '.');
    }

    /**
     * Simpan tanda tangan digital & catatan orang tua untuk tanggal tertentu.
     */
    public function parentSign(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'log_date' => 'required|date',
            'parent_name' => 'required|string|max:120',
            'parent_note' => 'nullable|string|max:1000',
            'parent_signature' => 'nullable|string',
        ]);

        $studentId = (int) $validated['student_id'];
        $allowedBySession = (int) session('ramadan_parent_student_id') === $studentId;
        $allowedByStudentGuard = Auth::guard('student')->check() && (int) Auth::guard('student')->id() === $studentId;

        if (!$allowedBySession && !$allowedByStudentGuard) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $logDate = Carbon::parse($validated['log_date'])->toDateString();
        $existingLog = RamadanLog::where('student_id', $studentId)
            ->whereDate('date', $logDate)
            ->first();

        $signature = trim((string) ($validated['parent_signature'] ?? ''));
        if ($signature !== '') {
            if (!str_starts_with($signature, 'data:image/png;base64,') || strlen($signature) > 300000) {
                return back()->withInput()->with('error', 'Format tanda tangan tidak valid atau terlalu besar.');
            }
        } elseif ($existingLog && !empty($existingLog->parent_signature)) {
            $signature = $existingLog->parent_signature;
        } else {
            return back()->withInput()->with('error', 'Silakan buat tanda tangan terlebih dahulu pada kotak tanda tangan.');
        }

        $log = RamadanLog::firstOrNew([
            'student_id' => $studentId,
            'date' => $logDate,
        ]);

        if (!$log->exists) {
            $log->is_fasting = false;
        }

        $log->parent_name = trim($validated['parent_name']);
        $log->parent_note = $validated['parent_note'] ?? null;
        $log->parent_signature = $signature;
        $log->parent_signed_at = now();
        $log->save();

        $this->syncStudentPoints($studentId);

        return redirect()->route('ramadan.parent.index', ['date' => $logDate])
            ->with('success', 'Alhamdulillah! Tanda tangan dan catatan orang tua berhasil disimpan.');
    }

    public function adminReport(Request $request)
    {
        $classes = SchoolClass::orderBy('name', 'asc')->get();
        $selectedClass = $request->get('class_id');
        $date = $request->get('date', Carbon::now('Asia/Jakarta')->toDateString());
        $isFriday = Carbon::parse($date)->isFriday();
        $setting = self::getSetting();
        $isAdmin = Auth::user()->hasAnyRole(['Superadmin', 'Admin']);

        $reports = collect();
        $latestLogs = collect();
        $stats = [
            'total_students' => 0,
            'fasting_count' => 0,
            'prayer_complete_count' => 0,
            'friday_log_count' => 0,
            'percentage_fasting' => 0,
        ];

        if ($selectedClass) {
            $reports = Student::where('class_id', $selectedClass)
                ->with(['ramadanLogs' => function ($query) use ($date) {
                    $query->whereDate('date', $date);
                }])
                ->orderBy('name', 'asc')
                ->get();

            $stats['total_students'] = $reports->count();

            $stats['fasting_count'] = $reports->filter(function ($s) {
                return $s->ramadanLogs->first()?->is_fasting;
            })->count();

            $stats['prayer_complete_count'] = $reports->filter(function ($s) {
                $log = $s->ramadanLogs->first();
                $prayers = isset($log->prayers) && is_array($log->prayers) ? $log->prayers : [];

                return count(array_filter($prayers)) == 5;
            })->count();

            $stats['friday_log_count'] = $reports->filter(function ($s) {
                return !empty($s->ramadanLogs->first()?->friday_khotib);
            })->count();
        } else {
            $stats['total_students'] = Student::whereHas('schoolClass')->count();

            $logsToday = RamadanLog::whereHas('student.schoolClass')
                ->whereDate('date', $date)
                ->get();

            $stats['fasting_count'] = $logsToday->where('is_fasting', true)->count();

            $stats['prayer_complete_count'] = $logsToday->filter(function ($log) {
                $prayers = is_array($log->prayers) ? $log->prayers : [];

                return count(array_filter($prayers)) == 5;
            })->count();

            $stats['friday_log_count'] = $logsToday->whereNotNull('friday_khotib')->count();

            $query = RamadanLog::with(['student.schoolClass'])
                ->whereHas('student.schoolClass')
                ->whereDate('date', $date);

            if ($request->status === 'pending') {
                $query->whereNull('teacher_verified_at');
            }

            if ($request->search) {
                $query->whereHas('student', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            }

            $latestLogs = $query->orderBy('updated_at', 'desc')->paginate(12)->withQueryString();
        }

        $stats['percentage_fasting'] = $stats['total_students'] > 0
            ? round(($stats['fasting_count'] / $stats['total_students']) * 100)
            : 0;

        $startDate = self::getStartDate();
        $todayDate = Carbon::now('Asia/Jakarta')->toDateString();

        $topStudentsQuery = Student::with('schoolClass')
            ->whereHas('schoolClass')
            ->withCount(['ramadanLogs' => function ($query) use ($startDate, $todayDate) {
                $query->whereBetween('date', [$startDate, $todayDate]);
            }]);

        if ($selectedClass) {
            $topStudentsQuery->where('class_id', $selectedClass);
        }

        $topStudents = $topStudentsQuery->orderByDesc('ramadan_logs_count')
            ->take(3)
            ->get()
            ->map(function ($student) {
                $student->total_logs_count = $student->ramadan_logs_count;

                return $student;
            });

        return view('ramadan.admin_report', compact(
            'classes',
            'reports',
            'selectedClass',
            'date',
            'isFriday',
            'stats',
            'latestLogs',
            'topStudents',
            'setting',
            'isAdmin'
        ));
    }

    /**
     * Simpan pengaturan periode & bobot poin Ramadhan oleh Admin.
     */
    public function updateSettings(Request $request)
    {
        if (!Auth::user()->hasAnyRole(['Superadmin', 'Admin'])) {
            abort(403, 'Hanya Admin yang dapat mengubah pengaturan dan poin Ramadhan.');
        }

        $validated = $request->validate([
            'hijri_label' => 'required|string|max:60',
            'start_date' => 'required|date',
            'total_days' => 'required|integer|min:1|max:31',
            'default_city' => 'required|string|max:80',
            'is_open' => 'nullable|boolean',
            'point_fasting' => 'required|integer|min:0|max:500',
            'point_prayer_jamaah' => 'required|integer|min:0|max:500',
            'point_prayer_alone' => 'required|integer|min:0|max:500',
            'point_tarawih' => 'required|integer|min:0|max:500',
            'point_witir' => 'required|integer|min:0|max:500',
            'point_dhuha' => 'required|integer|min:0|max:500',
            'point_rawatib' => 'required|integer|min:0|max:500',
            'point_sedekah' => 'required|integer|min:0|max:500',
            'point_tadarus' => 'required|integer|min:0|max:500',
            'point_school_activity' => 'required|integer|min:0|max:500',
            'point_friday' => 'required|integer|min:0|max:500',
            'point_kultum' => 'required|integer|min:0|max:500',
            'point_parent_verified' => 'required|integer|min:0|max:500',
        ]);

        $setting = RamadanSetting::first() ?? new RamadanSetting();
        $setting->fill([
            'hijri_label' => trim($validated['hijri_label']),
            'start_date' => $validated['start_date'],
            'total_days' => (int) $validated['total_days'],
            'default_city' => trim($validated['default_city']),
            'is_open' => $request->boolean('is_open'),
            'point_fasting' => (int) $validated['point_fasting'],
            'point_prayer_jamaah' => (int) $validated['point_prayer_jamaah'],
            'point_prayer_alone' => (int) $validated['point_prayer_alone'],
            'point_tarawih' => (int) $validated['point_tarawih'],
            'point_witir' => (int) $validated['point_witir'],
            'point_dhuha' => (int) $validated['point_dhuha'],
            'point_rawatib' => (int) $validated['point_rawatib'],
            'point_sedekah' => (int) $validated['point_sedekah'],
            'point_tadarus' => (int) $validated['point_tadarus'],
            'point_school_activity' => (int) $validated['point_school_activity'],
            'point_friday' => (int) $validated['point_friday'],
            'point_kultum' => (int) $validated['point_kultum'],
            'point_parent_verified' => (int) $validated['point_parent_verified'],
        ]);
        $setting->save();
        RamadanSetting::clearCache();

        if ($request->boolean('recalculate_points')) {
            $studentIds = RamadanLog::select('student_id')->distinct()->pluck('student_id');
            foreach ($studentIds as $sid) {
                $this->syncStudentPoints($sid);
            }

            return redirect()->route('admin.ramadan.reports', ['tab' => 'settings'])
                ->with('success', 'Pengaturan & bobot poin Ramadhan berhasil disimpan, dan poin ' . $studentIds->count() . ' siswa telah dihitung ulang.');
        }

        return redirect()->route('admin.ramadan.reports', ['tab' => 'settings'])
            ->with('success', 'Pengaturan & bobot poin Ramadhan berhasil disimpan.');
    }

    public function verifyFriday(Request $request, $id)
    {
        $log = RamadanLog::findOrFail($id);

        $validated = $request->validate([
            'teacher_score' => 'required|numeric|min:0|max:100',
            'teacher_note' => 'nullable|string|max:500',
        ], [
            'teacher_score.min' => 'Nilai tidak boleh kurang dari 0.',
            'teacher_score.max' => 'Nilai tidak boleh lebih dari 100.',
        ]);

        $log->update([
            'teacher_score' => $validated['teacher_score'],
            'teacher_note' => $validated['teacher_note'],
            'teacher_verified_at' => now(),
            'teacher_id' => Auth::id(),
        ]);

        return back()->with('success', 'Penilaian berhasil disimpan.');
    }
}
