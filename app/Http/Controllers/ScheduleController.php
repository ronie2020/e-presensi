<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduleRegular; 
use App\Models\ScheduleSpecial; 
use App\Models\ScheduleSession;
use App\Models\SchoolClass;
use Carbon\Carbon; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache; 
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage; 

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // Data Jam Reguler
        $regularSchedules = ScheduleRegular::all()->keyBy('day_name');
        
        // Data Jadwal Khusus
        $specialSchedules = ScheduleSpecial::orderBy('date', 'desc')->get();
        
        $hasBellCategory = Schema::hasColumn('learning_schedules', 'bell_category');

        // Data Jadwal Bel Reguler (Diurutkan berdasarkan Hari lalu Jam)
        $regularQuery = DB::table('learning_schedules');
        if ($hasBellCategory) {
            $regularQuery->where('bell_category', 'regular');
        }
        $learningSchedules = $regularQuery
            ->orderByRaw("FIELD(day_type, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat')")
            ->orderBy('trigger_time', 'asc')
            ->get();

        // Data Jadwal Bel Ujian (Berdasarkan Tanggal Khusus)
        $examBells = $hasBellCategory
            ? DB::table('learning_schedules')
                ->where('bell_category', 'exam')
                ->orderBy('special_date', 'asc')
                ->orderBy('trigger_time', 'asc')
                ->get()
            : collect();

        // Mengambil status toggle Master Bel dari Cache (Default: true)
        $bellSettings = (object) ['is_active' => Cache::get('is_bell_active', true)];

        // Data Jadwal Multi-Sesi / Shift per Kelas & Tingkat
        $scheduleSessions = Schema::hasTable('schedule_sessions')
            ? ScheduleSession::with('schoolClass')
                ->orderBy('schedule_type', 'asc')
                ->orderBy('special_date', 'desc')
                ->orderBy('day_name', 'asc')
                ->orderBy('start_in', 'asc')
                ->get()
            : collect();

        $classes = SchoolClass::orderBy('name', 'asc')->get();

        return view('admin.schedules.index', [
            'regularSchedules' => $regularSchedules,
            'specialSchedules' => $specialSchedules,
            'learningSchedules' => $learningSchedules,
            'examBells' => $examBells,
            'bellSettings' => $bellSettings,
            'scheduleSessions' => $scheduleSessions,
            'classes' => $classes,
        ]);
    }

    /**
     * Ambil jadwal bel untuk tanggal tertentu (dipakai Kiosk & Display).
     * Jika ada Bel Ujian aktif pada tanggal tersebut, Bel Ujian menggantikan Bel Reguler hari itu.
     */
    public static function getBellsForDate(Carbon $date)
    {
        $dayNames = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        $dayName = $dayNames[$date->dayOfWeek] ?? 'Senin';

        if (Schema::hasColumn('learning_schedules', 'bell_category')) {
            $examBells = DB::table('learning_schedules')
                ->where('bell_category', 'exam')
                ->where('is_active', true)
                ->whereDate('special_date', $date->toDateString())
                ->orderBy('trigger_time', 'asc')
                ->get();

            if ($examBells->isNotEmpty()) {
                return $examBells;
            }

            return DB::table('learning_schedules')
                ->where('bell_category', 'regular')
                ->where('is_active', true)
                ->where('day_type', $dayName)
                ->orderBy('trigger_time', 'asc')
                ->get();
        }

        return DB::table('learning_schedules')
            ->where('day_type', $dayName)
            ->orderBy('trigger_time', 'asc')
            ->get();
    }

    // ==========================================
    // JADWAL MULTI-SESI / SHIFT PER TINGKAT & KELAS
    // ==========================================

    public function storeSession(Request $request)
    {
        $request->validate([
            'session_name'  => 'required|string|max:100',
            'schedule_type' => 'required|in:regular,special',
            'day_name'      => 'nullable|string|in:Semua,Senin,Selasa-Kamis,Jumat',
            'special_date'  => 'nullable|date',
            'target_type'   => 'required|in:grade,class',
            'target_value'  => 'required|string|max:50',
            'start_in'      => 'required',
            'end_in'        => 'required|after_or_equal:start_in',
            'start_out'     => 'required|after:end_in',
            'end_out'       => 'required|after_or_equal:start_out',
        ], [
            'end_in.after_or_equal'    => 'Batas tepat waktu tidak boleh lebih awal dari jam buka masuk.',
            'start_out.after'          => 'Jam mulai pulang harus setelah batas masuk.',
            'end_out.after_or_equal'   => 'Batas akhir pulang tidak boleh lebih awal dari jam mulai pulang.',
        ]);

        if ($request->schedule_type === 'regular' && empty($request->day_name)) {
            return back()->with('error', 'Pilih hari untuk sesi reguler.')->withInput();
        }
        if ($request->schedule_type === 'special' && empty($request->special_date)) {
            return back()->with('error', 'Pilih tanggal untuk sesi khusus.')->withInput();
        }

        ScheduleSession::create([
            'session_name'  => $request->session_name,
            'schedule_type' => $request->schedule_type,
            'day_name'      => $request->schedule_type === 'regular' ? $request->day_name : null,
            'special_date'  => $request->schedule_type === 'special' ? $request->special_date : null,
            'target_type'   => $request->target_type,
            'target_value'  => $request->target_value,
            'start_in'      => $request->start_in,
            'end_in'        => $request->end_in,
            'start_out'     => $request->start_out,
            'end_out'       => $request->end_out,
            'is_active'     => true,
        ]);

        return redirect()->route('schedules.index')->with('success', "Jadwal {$request->session_name} berhasil ditambahkan!");
    }

    public function toggleSession($id)
    {
        $session = ScheduleSession::findOrFail($id);
        $session->update(['is_active' => !$session->is_active]);

        $statusText = $session->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('schedules.index')->with('success', "Jadwal {$session->session_name} berhasil {$statusText}.");
    }

    public function updateSession(Request $request, $id)
    {
        $session = ScheduleSession::findOrFail($id);

        $request->validate([
            'session_name'  => 'required|string|max:100',
            'schedule_type' => 'required|in:regular,special',
            'day_name'      => 'nullable|string|in:Semua,Senin,Selasa-Kamis,Jumat',
            'special_date'  => 'nullable|date',
            'target_type'   => 'required|in:grade,class',
            'target_value'  => 'required|string|max:50',
            'start_in'      => 'required',
            'end_in'        => 'required|after_or_equal:start_in',
            'start_out'     => 'required|after:end_in',
            'end_out'       => 'required|after_or_equal:start_out',
        ], [
            'end_in.after_or_equal'  => 'Batas tepat waktu tidak boleh lebih awal dari jam buka masuk.',
            'start_out.after'        => 'Jam mulai pulang harus setelah batas masuk.',
            'end_out.after_or_equal' => 'Batas akhir pulang tidak boleh lebih awal dari jam mulai pulang.',
        ]);

        if ($request->schedule_type === 'regular' && empty($request->day_name)) {
            return back()->with('error', 'Pilih hari untuk sesi reguler.');
        }
        if ($request->schedule_type === 'special' && empty($request->special_date)) {
            return back()->with('error', 'Pilih tanggal untuk sesi khusus.');
        }

        $session->update([
            'session_name'  => $request->session_name,
            'schedule_type' => $request->schedule_type,
            'day_name'      => $request->schedule_type === 'regular' ? $request->day_name : null,
            'special_date'  => $request->schedule_type === 'special' ? $request->special_date : null,
            'target_type'   => $request->target_type,
            'target_value'  => $request->target_value,
            'start_in'      => $request->start_in,
            'end_in'        => $request->end_in,
            'start_out'     => $request->start_out,
            'end_out'       => $request->end_out,
        ]);

        return redirect()->route('schedules.index')->with('success', "Jadwal {$session->session_name} berhasil diperbarui!");
    }

    public function destroySession($id)
    {
        $session = ScheduleSession::findOrFail($id);
        $session->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal sesi berhasil dihapus.');
    }

    // ==========================================
    // JAM REGULER & KHUSUS
    // ==========================================

    public function storeRegular(Request $request)
    {
        // Validasi input form - Disesuaikan dengan pilihan hari yang baru
        $request->validate([
            'day_type.*' => 'required|string|in:Senin,Selasa-Kamis,Jumat', 
            'start_in.*' => 'required', 
            'end_in.*'   => 'required|after:start_in.*', 
            'start_out.*'=> 'required',
            'end_out.*'  => 'required|after:start_out.*', 
        ]);

        if ($request->has('day_type')) {
            foreach ($request->day_type as $index => $dayType) {
                if (isset($request->start_in[$index])) {   
                    ScheduleRegular::updateOrCreate(
                        ['day_name' => $dayType], 
                            [   
                                'day_type'  => $dayType, // Tambahkan baris ini
                                'start_in'  => $request->start_in[$index],
                                'end_in'    => $request->end_in[$index],
                                'start_out' => $request->start_out[$index],
                                'end_out'   => $request->end_out[$index],
                            ]
                        );
                }
            }
        }

        return back()->with('success', 'Jam Sekolah Reguler berhasil diperbarui.');
    }

    public function storeSpecial(Request $request)
    {
        $request->merge(['is_holiday' => $request->has('is_holiday') ? 1 : 0]);

        $validatedData = $request->validate([
            'date'        => 'required|date|unique:schedules_special,date',
            'description' => 'nullable|string|max:255',
            'is_holiday'  => 'boolean',
            'start_in'    => 'nullable|required_if:is_holiday,0',
            'end_in'      => 'nullable|required_if:is_holiday,0|after_or_equal:start_in',
            'start_out'   => 'nullable|required_if:is_holiday,0',
            'end_out'     => 'nullable|required_if:is_holiday,0|after_or_equal:start_out',
        ]);

        ScheduleSpecial::create($validatedData);

        return back()->with('success', 'Jadwal Khusus berhasil ditambahkan.');
    }

    public function destroySpecial($id)
    {
        $schedule = ScheduleSpecial::find($id);
        if($schedule) {
            $schedule->delete();
            return back()->with('success', 'Jadwal Khusus berhasil dihapus.');
        }
        return back()->with('error', 'Data tidak ditemukan.');
    }

    // ==========================================
    // JAM PEMBELAJARAN (BEL)
    // ==========================================

    public function storeLearning(Request $request)
    {
        $category = $request->input('bell_category', 'regular') === 'exam' ? 'exam' : 'regular';
        $hasBellCategory = Schema::hasColumn('learning_schedules', 'bell_category');

        if ($category === 'exam') {
            $request->validate([
                'special_date'  => 'required|date',
                'activity_name' => 'required|string|max:255',
                'trigger_time'  => 'required',
                'audio_file'    => 'nullable|mimes:mp3,wav|max:5120',
                'repeat_count'  => 'nullable|integer|min:1|max:5',
            ]);

            if ($hasBellCategory) {
                $conflict = DB::table('learning_schedules')
                    ->where('bell_category', 'exam')
                    ->whereDate('special_date', $request->special_date)
                    ->where('trigger_time', $request->trigger_time)
                    ->exists();

                if ($conflict) {
                    $jamStr = Carbon::parse($request->trigger_time)->format('H:i');
                    $tglStr = Carbon::parse($request->special_date)->translatedFormat('d M Y');
                    return back()->withInput()->withErrors([
                        'trigger_time' => "Sudah ada bel ujian jam {$jamStr} pada tanggal {$tglStr}.",
                    ]);
                }
            }

            $audioPath = null;
            if ($request->hasFile('audio_file')) {
                $audioPath = $request->file('audio_file')->store('bells', 'public');
            }

            $dayNames = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
            $dateObj = Carbon::parse($request->special_date);
            $dayName = $dayNames[$dateObj->dayOfWeek] ?? 'Senin';

            $row = [
                'day_type'      => $dayName,
                'activity_name' => $request->activity_name,
                'trigger_time'  => $request->trigger_time,
                'audio_file'    => $audioPath,
                'repeat_count'  => max(1, min(5, (int) ($request->input('repeat_count', 1)))),
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
            if ($hasBellCategory) {
                $row['bell_category'] = 'exam';
                $row['special_date']  = $request->special_date;
                $row['is_active']     = true;
            }

            DB::table('learning_schedules')->insert($row);

            return redirect()->back()->with('success', 'Jadwal Bel Ujian berhasil ditambahkan!');
        }

        $request->validate([
            'days' => 'required|array|min:1',
            'days.*' => 'string|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'activity_name' => 'required|string|max:255',
            'trigger_time' => 'required',
            'audio_file' => 'nullable|mimes:mp3,wav|max:5120',
            'repeat_count' => 'nullable|integer|min:1|max:5',
        ]);

        // Cek bentrok: pastikan belum ada jadwal reguler lain di jam yang sama untuk hari-hari yang dipilih
        $conflictQuery = DB::table('learning_schedules')
            ->whereIn('day_type', $request->days)
            ->where('trigger_time', $request->trigger_time);
        if ($hasBellCategory) {
            $conflictQuery->where('bell_category', 'regular');
        }
        $conflictDays = $conflictQuery->pluck('day_type')->unique()->values()->all();

        if (!empty($conflictDays)) {
            $jamStr = Carbon::parse($request->trigger_time)->format('H:i');
            return back()->withInput()->withErrors([
                'trigger_time' => "Sudah ada jadwal jam {$jamStr} untuk hari: " . implode(', ', $conflictDays) . '. Hapus/ubah dulu jadwal lama, atau hapus centang hari tersebut.',
            ]);
        }

        $audioPath = null;
        if ($request->hasFile('audio_file')) {
            $audioPath = $request->file('audio_file')->store('bells', 'public');
        }

        $repeatCount = max(1, min(5, (int) ($request->input('repeat_count', 1))));

        $rows = [];
        foreach ($request->days as $day) {
            $row = [
                'day_type' => $day,
                'activity_name' => $request->activity_name,
                'trigger_time' => $request->trigger_time,
                'audio_file' => $audioPath,
                'repeat_count' => $repeatCount,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if ($hasBellCategory) {
                $row['bell_category'] = 'regular';
                $row['special_date']  = null;
                $row['is_active']     = true;
            }
            $rows[] = $row;
        }

        DB::table('learning_schedules')->insert($rows);

        $dayCount = count($request->days);
        return redirect()->back()->with('success', "Jadwal bel berhasil ditambahkan untuk {$dayCount} hari!");
    }

    public function updateLearning(Request $request, $id)
    {
        $schedule = DB::table('learning_schedules')->where('id', $id)->first();
        $hasBellCategory = Schema::hasColumn('learning_schedules', 'bell_category');
        $category = $request->input('bell_category', ($schedule->bell_category ?? 'regular')) === 'exam' ? 'exam' : 'regular';

        if ($category === 'exam') {
            $request->validate([
                'special_date'  => 'required|date',
                'activity_name' => 'required|string|max:255',
                'trigger_time'  => 'required',
                'audio_file'    => 'nullable|mimes:mp3,wav|max:5120',
                'repeat_count'  => 'nullable|integer|min:1|max:5',
            ]);

            if ($hasBellCategory) {
                $conflict = DB::table('learning_schedules')
                    ->where('bell_category', 'exam')
                    ->whereDate('special_date', $request->special_date)
                    ->where('trigger_time', $request->trigger_time)
                    ->where('id', '!=', $id)
                    ->exists();

                if ($conflict) {
                    $jamStr = Carbon::parse($request->trigger_time)->format('H:i');
                    $tglStr = Carbon::parse($request->special_date)->translatedFormat('d M Y');
                    return back()->withInput()->withErrors([
                        'trigger_time' => "Sudah ada bel ujian lain jam {$jamStr} pada tanggal {$tglStr}.",
                    ]);
                }
            }

            $dayNames = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
            $dateObj = Carbon::parse($request->special_date);

            $updateData = [
                'day_type'      => $dayNames[$dateObj->dayOfWeek] ?? 'Senin',
                'activity_name' => $request->activity_name,
                'trigger_time'  => $request->trigger_time,
                'repeat_count'  => max(1, min(5, (int) ($request->input('repeat_count', 1)))),
                'updated_at'    => now(),
            ];
            if ($hasBellCategory) {
                $updateData['special_date'] = $request->special_date;
            }
        } else {
            $request->validate([
                'day_type' => 'required|string|in:Senin,Selasa,Rabu,Kamis,Jumat',
                'activity_name' => 'required|string|max:255',
                'trigger_time' => 'required',
                'audio_file' => 'nullable|mimes:mp3,wav|max:5120',
                'repeat_count' => 'nullable|integer|min:1|max:5',
            ]);

            // Cek bentrok dengan entri reguler lain (di luar dirinya sendiri) pada hari & jam yang sama
            $conflictQuery = DB::table('learning_schedules')
                ->where('day_type', $request->day_type)
                ->where('trigger_time', $request->trigger_time)
                ->where('id', '!=', $id);
            if ($hasBellCategory) {
                $conflictQuery->where('bell_category', 'regular');
            }
            if ($conflictQuery->exists()) {
                $jamStr = Carbon::parse($request->trigger_time)->format('H:i');
                return back()->withInput()->withErrors([
                    'trigger_time' => "Sudah ada jadwal lain jam {$jamStr} di hari {$request->day_type}.",
                ]);
            }

            $updateData = [
                'day_type' => $request->day_type,
                'activity_name' => $request->activity_name,
                'trigger_time' => $request->trigger_time,
                'repeat_count' => max(1, min(5, (int) ($request->input('repeat_count', 1)))),
                'updated_at' => now(),
            ];
        }

        // Jika upload audio baru
        if ($request->hasFile('audio_file')) {
            if ($schedule && $schedule->audio_file) {
                Storage::disk('public')->delete($schedule->audio_file);
            }
            $updateData['audio_file'] = $request->file('audio_file')->store('bells', 'public');
        }

        DB::table('learning_schedules')->where('id', $id)->update($updateData);

        return redirect()->back()->with('success', 'Jadwal bel berhasil diperbarui!');
    }

    /**
     * Salin seluruh jadwal bel dari 1 hari sumber ke satu/beberapa hari tujuan.
     * Jadwal lama di hari tujuan akan DIGANTI TOTAL (bukan ditambah), supaya
     * tidak bentrok dengan validasi jam ganda.
     */
    public function copyLearningDay(Request $request)
    {
        $request->validate([
            'source_day' => 'required|string|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'target_days' => 'required|array|min:1',
            'target_days.*' => 'string|in:Senin,Selasa,Rabu,Kamis,Jumat',
        ]);

        $sourceDay = $request->source_day;
        $targetDays = array_values(array_diff($request->target_days, [$sourceDay]));

        if (empty($targetDays)) {
            return back()->withErrors([
                'target_days' => 'Pilih hari tujuan yang berbeda dari hari sumber.',
            ]);
        }

        $hasBellCategory = Schema::hasColumn('learning_schedules', 'bell_category');
        $sourceQuery = DB::table('learning_schedules')->where('day_type', $sourceDay);
        if ($hasBellCategory) {
            $sourceQuery->where('bell_category', 'regular');
        }
        $sourceEntries = $sourceQuery->get();

        if ($sourceEntries->isEmpty()) {
            return back()->withErrors([
                'source_day' => "Belum ada jadwal bel di hari {$sourceDay} untuk disalin.",
            ]);
        }

        DB::transaction(function () use ($sourceEntries, $targetDays, $hasBellCategory) {
            foreach ($targetDays as $day) {
                // Bersihkan dulu jadwal reguler lama di hari tujuan (replace total)
                $delQuery = DB::table('learning_schedules')->where('day_type', $day);
                if ($hasBellCategory) {
                    $delQuery->where('bell_category', 'regular');
                }
                $delQuery->delete();

                $rows = $sourceEntries->map(function ($entry) use ($day, $hasBellCategory) {
                    $row = [
                        'day_type' => $day,
                        'activity_name' => $entry->activity_name,
                        'trigger_time' => $entry->trigger_time,
                        'audio_file' => $entry->audio_file,
                        'repeat_count' => $entry->repeat_count ?? 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    if ($hasBellCategory) {
                        $row['bell_category'] = 'regular';
                        $row['special_date']  = null;
                        $row['is_active']     = $entry->is_active ?? true;
                    }
                    return $row;
                })->toArray();

                DB::table('learning_schedules')->insert($rows);
            }
        });

        return redirect()->back()->with('success', 'Jadwal ' . $sourceDay . ' berhasil disalin ke: ' . implode(', ', $targetDays) . '. Jadwal lama di hari tujuan sudah diganti.');
    }

    public function toggleLearning($id)
    {
        if (!Schema::hasColumn('learning_schedules', 'is_active')) {
            return redirect()->back();
        }
        $bell = DB::table('learning_schedules')->where('id', $id)->first();
        if ($bell) {
            $newState = !($bell->is_active ?? true);
            DB::table('learning_schedules')->where('id', $id)->update([
                'is_active'  => $newState,
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Status jadwal bel berhasil diperbarui.');
    }

    public function updateSettings(Request $request)
    {
        $isActive = $request->has('is_bell_active');
        
        // Simpan state secara global menggunakan Cache Laravel
        Cache::forever('is_bell_active', $isActive);

        return redirect()->back()->with('success', 'Pengaturan Master Bel berhasil diperbarui.');
    }

    public function destroyLearning($id)
    {
        $schedule = DB::table('learning_schedules')->where('id', $id)->first();
        
        if ($schedule && $schedule->audio_file) {
            Storage::disk('public')->delete($schedule->audio_file);
        }

        DB::table('learning_schedules')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Jadwal bel berhasil dihapus!');
    }
}