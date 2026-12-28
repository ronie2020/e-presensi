<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class StudentAuthController extends Controller
{
    /**
     * Tampilkan form login (Default ke Portal)
     */
    public function showLoginForm()
    {
        return view('auth.login-unified', ['activeTab' => 'siswa']);
    }

    /**
     * Tampilkan form login khusus Pembelajaran Digital (LMS / Materi)
     */
    public function showLearningLoginForm()
    {
        return view('auth.login-learning');
    }

    /**
     * Tampilkan form login khusus Ujian Berbasis Komputer (CBT)
     */
    public function showCbtLoginForm()
    {
        // Ambil jadwal ujian CBT yang aktif dan pada hari ini
        $activeExams = \App\Models\CbtExam::where('is_active', 1)
            ->whereDate('start_time', '<=', now()->toDateString())
            ->whereDate('end_time', '>=', now()->toDateString())
            ->orderBy('start_time', 'asc')
            ->get();

        return view('auth.login-cbt', compact('activeExams'));
    }

    public function showRamadanEntry()
    {
        if (Auth::guard('student')->check()) {
            return redirect()->route('student.ramadan.index');
        }

        $setting = RamadanLogController::getSetting();
        return view('ramadan.entry', compact('setting'));
    }

    /**
     * Proses Login Siswa
     */
    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'student_id' => 'required|string',
            'intended_app' => 'nullable|string' // Menangkap asal login (lms/cbt)
        ]);

        // 2. Cari Siswa
        $student = Student::where('student_id', $request->student_id)
                    ->orWhere('nis', $request->student_id)
                    ->first();

        if (!$student) {
            return back()->with('error', 'NISN/NIS tidak ditemukan.')->withInput();
        }

        // 3. Proses Login
        Auth::guard('student')->login($student);
        $request->session()->regenerate();
        session(['portal_role' => 'student']);

        // Cek Status Alumni
        if ($student->status === 'graduated') {
            return redirect()->route('alumni.dashboard')->with('success', 'Selamat datang kembali, Alumni!');
        }

        // 4. Redirect Khusus (Jika login dari tombol spesifik di halaman depan/preview)
        if ($request->filled('redirect_url')) {
            return redirect()->to($request->input('redirect_url'))->with('success', 'Selamat datang, ' . $student->name . '! Silakan lanjutkan belajar.');
        }

        $intended = $request->input('intended_app');

        if ($intended === 'cbt') {
            return redirect()->route('student.exam.index')->with('success', 'Selamat datang di Ruang Ujian.');
        } 
        
        if ($intended === 'lms') {
            return redirect()->route('students.learning.index')->with('success', 'Selamat datang di Ruang Belajar.');
        }

        if ($intended === 'ramadan') {
            return redirect()->route('student.ramadan.index')->with('success', 'Selamat datang di Jurnal Ramadhan, ' . $student->name . '!');
        }

        // 5. DEFAULT REDIRECT: Langsung ke Portal Siswa tab Ringkasan
        return redirect()
            ->route('portal.show', $student->id)
            ->with('success', 'Selamat datang, ' . $student->name . '!');
    }

    /**
     * Logout Siswa
     */
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.index');
    }
}