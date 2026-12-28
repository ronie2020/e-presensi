<?php

use Illuminate\Support\Facades\Route;

// =========================================================================
//  IMPORT CONTROLLERS
// =========================================================================

// Utama
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LandingPageController; 
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\GuestBookController; 
use App\Http\Controllers\KioskController;
use App\Http\Controllers\AdminPpdbController;
use App\Http\Controllers\DisplayController;

// Akademik & Siswa
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AttendanceSiswaController;
use App\Http\Controllers\DisciplineController;
use App\Http\Controllers\DisciplineTypeController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ReportArchiveController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TeachingLoadController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\SchoolActivityController;
use App\Http\Controllers\TeachingController;
use App\Http\Controllers\GraduationController; 
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\StudentPermitController; 
use App\Http\Controllers\PiketController;
use App\Http\Controllers\StudentHelpController;
use App\Http\Controllers\HelpTicketController;
use App\Http\Controllers\ClassReportController;
use App\Http\Controllers\PromotionController;

// LMS (Learning Management System)
use App\Http\Controllers\LmsMaterialController;
use App\Http\Controllers\LmsAssignmentController;
use App\Http\Controllers\LmsGradeController; 
use App\Http\Controllers\StudentLmsController;
use App\Http\Controllers\StudentQuizController; 

// CBT & Ujian
use App\Http\Controllers\CbtController;
use App\Http\Controllers\CbtEventController;
use App\Http\Controllers\CbtQuestionController;
use App\Http\Controllers\CbtMonitoringController; 
use App\Http\Controllers\CbtAnalysisController; 
use App\Http\Controllers\SebController;
use App\Http\Controllers\CbtBankController;


// Portal Siswa
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentValidationController;
use App\Http\Controllers\StudentExamController;
use App\Http\Controllers\StudentScheduleController;
use App\Http\Controllers\StudentHabitController; 

// Perpustakaan
use App\Http\Controllers\BookController;
use App\Http\Controllers\LibraryDashboardController;
use App\Http\Controllers\LibraryCirculationController;
use App\Http\Controllers\LibraryKioskController;
use App\Http\Controllers\LibraryToolsController;

// Persuratan & Dinas
use App\Http\Controllers\LetterIncomingController;
use App\Http\Controllers\LetterOutgoingController;
use App\Http\Controllers\SptController;
use App\Http\Controllers\SppdController;

// CheckSebMode
use App\Http\Middleware\CheckSebMode;

use App\Http\Controllers\AdminAlumniController;
use App\Http\Controllers\AcademicCalendarController; 
use App\Http\Controllers\AttendanceConfigController;

// Buku Penghubung, Pengaduan & Kebiasaan Guru
use App\Http\Controllers\LiaisonBookController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\TeacherHabitController; 

// CONTROLLER BIMBINGAN KONSELING (BK)
use App\Http\Controllers\BkStudentController; 
use App\Http\Controllers\BkTeacherController; 
use App\Http\Controllers\RecoveryController;
use App\Http\Controllers\PointResetController;

// CONTROLLER RAMADAN LOG
use App\Http\Controllers\RamadanLogController;
use App\Http\Controllers\RamadanReportController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
//  1. HALAMAN PUBLIK & KIOSK (Tanpa Login)
// =========================================================================

Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/superadmin', function () {
    return redirect()->route('dashboard');
})->middleware('auth');
Route::get('/super-admin', function () {
    return redirect()->route('dashboard');
})->middleware('auth');
Route::get('/admin', function () {
    return redirect()->route('dashboard');
})->middleware('auth');
Route::get('/kegiatan', [LandingPageController::class, 'activities'])->name('public.activities');
Route::get('/prestasi', [LandingPageController::class, 'achievements'])->name('public.achievements');
Route::get('/testimoni', [LandingPageController::class, 'testimonials'])->name('public.testimonials'); 
Route::get('/artikel', [LandingPageController::class, 'articles'])->name('articles.index'); 
Route::get('/guru', [LandingPageController::class, 'teachers'])->name('teachers.index');
Route::get('/guru/{id}', [LandingPageController::class, 'teacherDetail'])->name('teachers.show');
Route::get('/guru/{id}/cv', [LandingPageController::class, 'downloadCv'])->name('teachers.cv');
Route::get('/guru/{id}/vcard', [LandingPageController::class, 'downloadVcard'])->name('teachers.vcard');
Route::post('/guestbook', [GuestBookController::class, 'store'])->name('guestbook.store');
Route::get('/display/jadwal', [DisplayController::class, 'index'])->name('display.schedules.show');
Route::get('/api/display/jadwal', [DisplayController::class, 'getData'])->name('api.display.schedules');

// --- ROUTE PPDB PUBLIK ---
Route::prefix('ppdb')->name('ppdb.')->group(function () {    
    Route::get('/register', [PpdbController::class, 'create'])->name('create');
    Route::post('/store', [PpdbController::class, 'store'])->name('store');
    Route::get('/success/{code}', [PpdbController::class, 'success'])->name('success');  
    Route::get('/check', [PpdbController::class, 'index'])->name('check');
    Route::post('/check', [PpdbController::class, 'search'])->name('search');
    Route::get('/print-letter/{id}', [PpdbController::class, 'printLetter'])->name('print.letter');

    // Fitur Pendaftaran Kolektif (Guru SD)
    Route::get('/kolektif', [PpdbController::class, 'collective'])->name('collective');
    Route::get('/kolektif/success', [PpdbController::class, 'collectiveSuccess'])->name('collective.success');
    Route::post('/import', [PpdbController::class, 'importExcel'])->name('import');
    Route::get('/template', [PpdbController::class, 'downloadTemplate'])->name('download_template');
});

Route::get('/kiosk', [KioskController::class, 'showKiosk'])->name('kiosk.show');
Route::post('/kiosk/process', [KioskController::class, 'processKioskScan'])->name('kiosk.process');
Route::post('/kiosk/sync-batch', [KioskController::class, 'syncBatch'])->name('kiosk.sync-batch');
Route::get('/kiosk/face-descriptors', [FaceRecognitionController::class, 'getDescriptors'])->name('kiosk.face-descriptors');
Route::get('/api/face/descriptors', [FaceRecognitionController::class, 'getDescriptors'])->name('face.descriptors');
Route::get('/portal', [StudentPortalController::class, 'index'])->name('portal.index');
Route::post('/portal/search', [StudentPortalController::class, 'search'])->name('portal.search');
Route::get('/portal/{student_id}', [StudentPortalController::class, 'show'])->name('portal.show');
Route::get('/portal/student/{id}/card', [StudentPortalController::class, 'printCard'])->name('portal.card');
Route::get('/portal/{id}/biodata', [StudentPortalController::class, 'biodata'])->name('portal.biodata');
Route::get('/portal/{id}/report-card', [StudentPortalController::class, 'printReportCard'])->name('portal.report_card');
Route::get('/portal/report-archive/{file}/{type}', [ReportArchiveController::class, 'studentDownload'])
    ->whereIn('type', ['report', 'cover'])
    ->name('portal.report_archive.download');

// --- HALAMAN ORANG TUA RAMADHAN (Pantau & Tanda Tangan) ---
Route::get('/ramadan', [StudentAuthController::class, 'showRamadanEntry'])->name('ramadan.entry');
Route::prefix('ramadan/orang-tua')->name('ramadan.parent.')->group(function () {
    Route::get('/', [RamadanLogController::class, 'parentIndex'])->name('index');
    Route::post('/cek', [RamadanLogController::class, 'parentLookup'])->name('lookup');
    Route::post('/sign', [RamadanLogController::class, 'parentSign'])->name('sign');
});
Route::get('/kelulusan', [GraduationController::class, 'index'])->name('graduation.index');
Route::post('/kelulusan/cek', [GraduationController::class, 'check'])->name('graduation.check');
Route::get('/kelulusan/cetak/{id}', [GraduationController::class, 'printSkl'])->name('graduation.print');
Route::get('/library/kiosk', [LibraryKioskController::class, 'index'])->name('library.kiosk.index');
Route::post('/library/kiosk/process', [LibraryKioskController::class, 'process'])->name('library.kiosk.process');
Route::get('/katalog', [BookController::class, 'catalogue'])->name('library.catalogue');
Route::get('/katalog/baca/{book}', [BookController::class, 'read'])->name('library.books.read');

// --- ROUTE PUBLIK PREVIEW LMS (KATALOG BELAJAR) ---
Route::get('/belajar/materi/{id}', [StudentLmsController::class, 'publicPreview'])->name('lms.public.preview');

// --- PUSAT BANTUAN SISWA (HELPDESK & CARI NISN) ---
Route::prefix('student-help')->name('student.help.')->group(function() {
    Route::get('/search-nisn', [StudentHelpController::class, 'searchNisn'])->name('search-nisn');
    Route::get('/data', [StudentHelpController::class, 'getHelpData'])->name('data');
});

// --- PENGAJUAN KENDALA / TIKET BANTUAN SISTEM (SISWA & GURU) ---
Route::post('/help-tickets', [HelpTicketController::class, 'store'])->name('help-tickets.store');

// =========================================================================
//  2. SISTEM SISWA (LOGIN & AREA SISWA)
// =========================================================================

// Auth Siswa
Route::middleware('guest:student')->group(function() {   
    Route::get('/seb-login', function () {
        return view('auth.seb_login');
    })->name('seb.login');
    Route::get('/student/login', [StudentAuthController::class, 'showLoginForm'])->name('student.login');
    
    // Halaman Khusus Login Pembelajaran Digital (LMS / Materi Pelajaran)
    Route::get('/student/login/learning', [StudentAuthController::class, 'showLearningLoginForm'])->name('student.login.learning');
    Route::get('/belajar/login', [StudentAuthController::class, 'showLearningLoginForm']);

    // Halaman Khusus Login Ujian Berbasis Komputer (CBT)
    Route::get('/student/login/cbt', [StudentAuthController::class, 'showCbtLoginForm'])->name('student.login.cbt');
    Route::get('/cbt/login', [StudentAuthController::class, 'showCbtLoginForm']);
});

// POST login siswa: throttle 10 percobaan per menit (anti brute-force NISN)
Route::post('/student/login', [StudentAuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('student.login.post');

Route::post('/student/logout', [StudentAuthController::class, 'logout'])->name('student.logout');

// =========================================================================
//  AREA SISWA GENERAL (Tanpa SEB Restriction)
// =========================================================================
Route::middleware(['auth:student'])->group(function () { 
    
    // --- 0. ROUTE VERIFIKASI DATA INDUK ---
    Route::get('/student/verify', [StudentValidationController::class, 'index'])->name('students.verify');
    Route::post('/student/verify', [StudentValidationController::class, 'process'])->name('students.verify.process');

    // --- 0B. ROUTE REKAM MANDIRI FACE RECOGNITION (PORTAL SISWA) ---
    Route::get('/student/face-enrollment', [FaceRecognitionController::class, 'studentIndex'])->name('student.face.index');
    Route::post('/student/face-enrollment', [FaceRecognitionController::class, 'studentStore'])->name('student.face.store');
    
    // --- 1. ROUTE BUKU PENGHUBUNG (SISI SISWA) ---
    Route::get('/student/penghubung', [LiaisonBookController::class, 'indexStudent'])
        ->name('student.liaison.index');   

    // --- 2. ROUTE PENGADUAN / LAPOR (SISI SISWA) ---
    Route::prefix('student/pengaduan')->name('student.complaints.')->group(function() {
        Route::get('/', [ComplaintController::class, 'history'])->name('index'); 
        Route::get('/buat', [ComplaintController::class, 'create'])->name('create'); 
        Route::post('/', [ComplaintController::class, 'store'])->name('store'); 
    });
    // --- 3. Route Jadwal Pelajaran Siswa ---
    Route::get('/student/jadwal', [StudentScheduleController::class, 'index'])->name('student.schedule.index');  
    Route::get('/student/api/chat/messages', [LiaisonBookController::class, 'getStudentChatMessages'])->name('student.liaison.chat.messages');
    Route::post('/student/api/chat/send', [LiaisonBookController::class, 'sendStudentChatMessage'])->name('student.liaison.chat.send');

    // --- 4. JURNAL KEBIASAAN BAIK (7 HABITS) ---
    Route::prefix('student/kebiasaan')->name('student.habits.')->group(function() { 
        Route::get('/dashboard', [StudentHabitController::class, 'dashboard'])->name('dashboard');
        Route::get('/isi-jurnal', [StudentHabitController::class, 'index'])->name('index');
        Route::post('/simpan', [StudentHabitController::class, 'store'])->name('store');
    });

    // --- 5. JURNAL Literasi Mandiri ---
     Route::post('/portal/literacy', [StudentPortalController::class, 'storeLiteracy'])
        ->name('portal.literacy.store');

    // -- 6. ROUTE FEEDBACK & RATING BK
    Route::post('/student/portal/bk-feedback/{id}', [StudentPortalController::class, 'storeBkFeedback'])
        ->name('student.portal.bk_feedback');

     //---- 7. SISTEM RAMADHAN SISWA ---
    Route::prefix('student/ramadan')->name('student.ramadan.')->group(function() {
        Route::get('/tracker', [RamadanLogController::class, 'studentIndex'])->name('index');
        Route::post('/save', [RamadanLogController::class, 'store'])->name('save');
    });
    Route::get('/ramadan/leaderboard', [RamadanLogController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/ramadan/leaderboard-alias', [RamadanLogController::class, 'leaderboard'])->name('ramadan.leaderboard');
    
    // --- 8. LAYANAN E-COUNSELING (BK) UNTUK SISWA ---
    Route::prefix('student/bk')->name('student.bk.')->group(function() {
        Route::get('/', [BkStudentController::class, 'index'])->name('index'); 
        Route::get('/konsultasi', [BkStudentController::class, 'create'])->name('create'); 
        Route::post('/', [BkStudentController::class, 'store'])->name('store'); 
        Route::get('/{id}', [BkStudentController::class, 'show'])->name('show'); 

    // --- ROUTE CHAT BK (SISI SISWA) ---
        Route::get('/chat/{id}', [BkStudentController::class, 'getMessages'])->name('chat.get');
        Route::post('/chat/{id}', [BkStudentController::class, 'sendMessage'])->name('chat.send');
    });
    
    // --- 9. LAPOR PRESTASI MANDIRI ---
    Route::post('/student/achievements', [StudentPortalController::class, 'storeStudentAchievement'])->name('student.achievements.store');
});

// =========================================================================
//  AREA ALUMNI (SETELAH LULUS)
// =========================================================================
Route::middleware(['auth:student'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [AlumniController::class, 'index'])->name('dashboard');
    Route::get('/tracer', [AlumniController::class, 'tracer'])->name('tracer');
    Route::post('/tracer', [AlumniController::class, 'storeTracer'])->name('store_tracer');
});

// =========================================================================
//  AREA PRIVAT SISWA AKTIF (LMS & UJIAN - DENGAN SEB CHECK)
// =========================================================================
Route::middleware(['auth:student', CheckSebMode::class])->group(function () {
    
     // A. LMS SISWA (Belajar & Tugas)  
    Route::prefix('students/learning')->name('students.learning.')->group(function () {
        Route::get('/', [StudentLmsController::class, 'index'])->name('index');
        Route::get('/subject/{subject_id}', [StudentLmsController::class, 'showSubject'])->name('subject.show');
        Route::get('/subject/{subject_id}/certificate', [StudentLmsController::class, 'downloadCertificate'])->name('subject.certificate');
        Route::get('/material/{id}/download', [StudentLmsController::class, 'downloadMaterial'])->name('material.download');
        
        // Upload Tugas & Kuis
        Route::post('/assignment/{id}/submit', [StudentLmsController::class, 'submitAssignment'])->name('assignment.submit');
        Route::get('/assignment/{id}/quiz', [StudentLmsController::class, 'startQuiz'])->name('assignment.quiz');
        Route::post('/assignment/{id}/quiz', [StudentQuizController::class, 'submit'])->name('assignment.quiz.submit');
        Route::post('/assignment/{id}/quiz/autosave', [StudentQuizController::class, 'autosave'])->name('assignment.quiz.autosave');
        
        // Route untuk memanggil halaman Learning Player Moodle-style
        Route::get('/{subjectId}/play', [\App\Http\Controllers\StudentLearningController::class, 'play'])->name('play');
       
        // Route AJAX untuk auto-save / menandai materi selesai dibaca
        Route::post('/mark-material', [\App\Http\Controllers\StudentLearningController::class, 'markMaterialComplete'])->name('mark-material');
        Route::post('/log-time', [\App\Http\Controllers\StudentLmsController::class, 'logTime'])->name('log-time');

        // Forum Diskusi LMS per Materi
        Route::get('/material/{materialId}/discussions', [\App\Http\Controllers\StudentLearningController::class, 'getDiscussions'])->name('discussions.index');
        Route::post('/material/{materialId}/discussions', [\App\Http\Controllers\StudentLearningController::class, 'storeDiscussion'])->name('discussions.store');
        Route::post('/discussions/{discussionId}/verify', [\App\Http\Controllers\StudentLearningController::class, 'verifyDiscussion'])->name('discussions.verify');
        Route::delete('/discussions/{discussionId}', [\App\Http\Controllers\StudentLearningController::class, 'destroyDiscussion'])->name('discussions.destroy');
    });
    // Alias singular URL untuk kompatibilitas frontend autosave
    Route::post('/student/learning/assignment/{id}/quiz/autosave', [StudentQuizController::class, 'autosave']);

    // B. UJIAN SISWA (CBT)    
    Route::prefix('student/exam')->name('student.exam.')->group(function () {
        Route::get('/', [StudentExamController::class, 'index'])->name('index');   
        Route::get('/csrf-token', [StudentExamController::class, 'csrfToken'])->name('csrf_token');
        
        // Upload Foto Kamera
        Route::post('/photo', [StudentExamController::class, 'uploadPhoto'])->name('photo');

        Route::middleware(['seb'])->group(function () {
            Route::get('/{exam}/start', [StudentExamController::class, 'showStart'])->name('show');
            Route::post('/{exam}/start', [StudentExamController::class, 'start'])->name('start');
            Route::get('/{exam}/run', [StudentExamController::class, 'run'])->name('run');
            Route::post('/answer', [StudentExamController::class, 'saveAnswer'])->name('saveAnswer');
            Route::post('/violation', [StudentExamController::class, 'logViolation'])->name('violation');
            Route::post('/ping', [StudentExamController::class, 'ping'])->name('ping');
            Route::post('/message-read', [StudentExamController::class, 'markMessageRead'])->name('message_read');
            Route::post('/{exam}/finish', [StudentExamController::class, 'finish'])->name('finish');
        });
    });
});

Route::get('/exam/{exam}/seb-landing', [SebController::class, 'landing'])->name('cbt.seb_landing');
Route::get('/exam/{id}/download-seb', [CbtController::class, 'download_seb'])->name('cbt.download_seb');

// =========================================================================
//  3. DASHBOARD ADMIN & GURU (Perlu Login)
// =========================================================================
Route::middleware('auth')->group(function () {
           
    // Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
     Route::get('/profile', function() {
        return redirect()->route('users.edit', auth()->id());
    })->name('profile.edit');

    // ===== ROUTE homeroom <---
    // =========================================================================
    Route::get('/homeroom/dashboard', [\App\Http\Controllers\HomeroomController::class, 'index'])->name('homeroom.dashboard');
    Route::get('/homeroom/print', [\App\Http\Controllers\HomeroomController::class, 'print'])->name('homeroom.print');
    Route::get('/homeroom/export', [\App\Http\Controllers\HomeroomController::class, 'export'])->name('homeroom.export'); 
    Route::prefix('report-archives')->name('report-archives.')->group(function () {
        Route::get('/', [ReportArchiveController::class, 'index'])->name('index');
        Route::post('/release', [ReportArchiveController::class, 'updateRelease'])->name('release');
        Route::post('/leger', [ReportArchiveController::class, 'uploadLeger'])->name('leger.upload');
        Route::get('/leger/{batch}/download', [ReportArchiveController::class, 'downloadLeger'])->name('leger.download');
        Route::delete('/leger/{batch}', [ReportArchiveController::class, 'deleteLeger'])->name('leger.delete');
        Route::post('/student-file', [ReportArchiveController::class, 'uploadStudentFile'])->name('student-file.upload');
        Route::get('/student-file/{file}/{type}', [ReportArchiveController::class, 'previewAdminFile'])
            ->whereIn('type', ['report', 'cover'])
            ->name('student-file.preview');
        Route::delete('/student-file/{file}/{type}', [ReportArchiveController::class, 'deleteStudentFile'])
            ->whereIn('type', ['report', 'cover'])
            ->name('student-file.delete');
    });
    Route::get('/admin/bk/early-warning', [\App\Http\Controllers\BkTeacherController::class, 'earlyWarning'])->name('admin.bk.early_warning');
    // =========================================================================
    
    // =========================================================================
    //  ROUTE REKAPITULASI KELAS (SUMMARY)    
    // =========================================================================
    Route::get('/reports/classes', [ReportController::class, 'indexClass'])->name('reports.class');
    
    Route::get('/reports/classes/print', [ClassReportController::class, 'print'])->name('reports.class.print');
    Route::get('/reports/classes/excel', [ClassReportController::class, 'exportExcel'])->name('reports.class.excel');
    
    Route::get('/reports/class-recap', [ClassReportController::class, 'index'])->name('reports.classReport');

    Route::get('/reports/class-detail', [ReportController::class, 'classReport'])->name('reports.class.detail');
    Route::get('/reports/class-detail/print', [ReportController::class, 'printClassReport'])->name('reports.printClassReport');

    // ===> LMS GURU (Materi, Tugas, & Nilai) <===
    Route::prefix('lms')->name('lms.')->group(function () {

        // --- ROUTE UNTUK MENGAMBIL DAFTAR BAB (API) ---
        Route::get('/api/subjects/{subject_id}/topics', function ($subject_id) {
            return \App\Models\Topic::where('subject_id', $subject_id)
                ->orderBy('order_number', 'asc')
                ->get(['id', 'title']);
        })->name('api.topics');   
        
        // ---> route topics <---
        Route::resource('topics', \App\Http\Controllers\LmsTopicController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);

        Route::get('/preview-player/{subject}/{class}', [\App\Http\Controllers\LmsMaterialController::class, 'previewPlayer'])->name('preview.player');

        Route::resource('materials', LmsMaterialController::class)->except(['show']);
        // Route untuk melihat log pembaca materi
        Route::get('/materials/{material}/readers', [\App\Http\Controllers\LmsMaterialController::class, 'readers'])->name('materials.readers');
        
        // Forum Diskusi LMS per Materi (Sisi Guru)
        Route::get('/materials/{materialId}/discussions', [\App\Http\Controllers\StudentLearningController::class, 'getDiscussions'])->name('materials.discussions.index');
        Route::post('/materials/{materialId}/discussions', [\App\Http\Controllers\StudentLearningController::class, 'storeDiscussion'])->name('materials.discussions.store');
        Route::post('/discussions/{discussionId}/verify', [\App\Http\Controllers\StudentLearningController::class, 'verifyDiscussion'])->name('discussions.verify');
        Route::delete('/discussions/{discussionId}', [\App\Http\Controllers\StudentLearningController::class, 'destroyDiscussion'])->name('discussions.destroy');

        Route::resource('assignments', LmsAssignmentController::class)->except(['show']);  
        Route::get('/assignments/{assignment}/submissions', [LmsAssignmentController::class, 'submissions'])->name('assignments.submissions');
         // ---> submission detail <---
        Route::get('/submissions/{submission}/detail', [LmsAssignmentController::class, 'showSubmissionDetail'])->name('submissions.detail');

        Route::post('/submissions/{submission}/grade', [LmsAssignmentController::class, 'grade'])->name('submissions.grade');
        Route::post('/assignments/{assignment}/grade-student/{student}', [LmsAssignmentController::class, 'gradeStudent'])->name('assignments.gradeStudent');
        Route::post('/assignments/{assignment}/grade-bulk', [LmsAssignmentController::class, 'gradeBulk'])->name('assignments.gradeBulk');
        Route::delete('/submissions/{id}', [LmsAssignmentController::class, 'destroySubmission'])->name('submissions.destroy');
        
        Route::get('/grades/recap', [LmsGradeController::class, 'index'])->name('grades.index');
        Route::get('/grades/export', [LmsGradeController::class, 'exportExcel'])->name('grades.export');
        Route::get('/grades/print', [LmsGradeController::class, 'printReport'])->name('grades.print');

        // Monitoring Progres Belajar Siswa untuk Guru
        Route::get('/monitoring', [LmsMaterialController::class, 'monitoring'])->name('monitoring');

    });

    // Jurnal Mengajar
    Route::prefix('teaching')->name('teaching.')->group(function () {
        Route::get('/', [TeachingController::class, 'index'])->name('index');
        Route::get('/history', [TeachingController::class, 'history'])->name('history');
        Route::post('/start/{schedule_id}', [TeachingController::class, 'start'])->name('start');
        Route::post('/attendance/manual', [TeachingController::class, 'storeManual'])->name('manual');
        Route::post('/bulk-present', [TeachingController::class, 'bulkPresent'])->name('bulk_present');
        Route::post('/bulk-alpha', [TeachingController::class, 'bulkAlpha'])->name('bulk_alpha');
        Route::get('/session/{id}', [TeachingController::class, 'show'])->name('show');            
        Route::get('/session/{id}/edit', [TeachingController::class, 'edit'])->name('edit');        
        Route::put('/session/{id}', [TeachingController::class, 'update'])->name('update');
        Route::post('/scan', [TeachingController::class, 'scan'])->name('scan');
        Route::post('/close/{id}', [TeachingController::class, 'close'])->name('close');
    });

   // =========================================================================
    // Manajemen Master Data (SISWA & KELAS)
    // =========================================================================
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
    Route::post('/students/import-photos', [StudentController::class, 'importPhotos'])->name('students.importPhotos');
    Route::get('/students/export', [StudentController::class, 'export'])->name('students.export'); 
    Route::get('/students/export-attendance', [StudentController::class, 'exportAttendance'])->name('students.exportAttendance'); 
    Route::get('/students/print-batch', [StudentController::class, 'printBatch'])->name('students.printBatch');
    Route::get('/students/print-class-distribution', [StudentController::class, 'printClassDistribution'])->name('students.print_class_distribution'); // <-- ROUTE BARU CETAK PEMBAGIAN KELAS
    Route::delete('/students/destroy-batch', [StudentController::class, 'destroyBatch'])->name('students.destroyBatch');
    Route::get('/students/{student}/card', [StudentController::class, 'card'])->name('students.card');   
    Route::post('/students/{student}/face-embedding', [StudentController::class, 'updateFaceEmbedding'])->name('students.updateFaceEmbedding');
    Route::delete('/students/{student}/face-embedding', [StudentController::class, 'deleteFaceEmbedding'])->name('students.deleteFaceEmbedding');
    Route::get('/api/face-descriptors', [StudentController::class, 'getFaceDescriptors'])->name('students.getFaceDescriptors');
    Route::post('/students/face/bulk-verify', [FaceRecognitionController::class, 'bulkVerify'])->name('students.face.bulk_verify');
    Route::post('/students/{student}/face/store', [FaceRecognitionController::class, 'adminStore'])->name('students.face.admin_store');
    Route::post('/students/{student}/face/verify', [FaceRecognitionController::class, 'verify'])->name('students.face.verify');
    Route::delete('/students/{student}/face/reset', [FaceRecognitionController::class, 'resetOrDeletePhoto'])->name('students.face.reset');
    Route::resource('students', StudentController::class); 
    Route::resource('classes', SchoolClassController::class);

    // --- BIOMETRIK FACE RECOGNITION SISWA ---
    Route::prefix('face-recognition')->name('face-recognition.')->group(function () {
        Route::get('/', [FaceRecognitionController::class, 'index'])->name('index');
        Route::get('/batch-candidates', [FaceRecognitionController::class, 'batchCandidates'])->name('batch-candidates');
        Route::post('/store', [FaceRecognitionController::class, 'store'])->name('store');
        Route::delete('/{id}', [FaceRecognitionController::class, 'destroy'])->name('destroy');
    });

    // ROUTE MUTASI & KENAIKAN KELAS DI SINI ---
    Route::prefix('promotions')->name('promotions.')->group(function () {
        Route::get('/', [PromotionController::class, 'index'])->name('index');
        Route::post('/process', [PromotionController::class, 'process'])->name('process');
    });
    
    // --- MANAJEMEN USER (GURU & STAFF) ---
    Route::get('users/export', [UserController::class, 'export'])->name('users.export');
    Route::post('users/import', [UserController::class, 'import'])->name('users.import');
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'update', 'destroy']);
    
    // =========================================================================
    // RESOURCE ADMIN (PRESTASI & AKTIVITAS)
    // =========================================================================
    Route::get('/achievements/export', [AchievementController::class, 'export'])->name('achievements.export');
    Route::patch('/achievements/{id}/verify', [AchievementController::class, 'verify'])->name('achievements.verify'); // TAMBAHAN: Route Verifikasi Laporan Siswa
    Route::resource('achievements', AchievementController::class)->except(['create', 'show']);
    Route::resource('school-activities', SchoolActivityController::class)->except(['create', 'show', 'edit']);

    // Jadwal
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules/regular', [ScheduleController::class, 'storeRegular'])->name('schedules.regular.store');
    Route::post('/schedules/special', [ScheduleController::class, 'storeSpecial'])->name('schedules.special.store');
    Route::delete('/schedules/special/{schedule}', [ScheduleController::class, 'destroySpecial'])->name('schedules.special.destroy');
    Route::post('/schedules/sessions', [ScheduleController::class, 'storeSession'])->name('schedules.sessions.store');
    Route::put('/schedules/sessions/{id}', [ScheduleController::class, 'updateSession'])->name('schedules.sessions.update');
    Route::post('/schedules/sessions/{id}/toggle', [ScheduleController::class, 'toggleSession'])->name('schedules.sessions.toggle');
    Route::delete('/schedules/sessions/{id}', [ScheduleController::class, 'destroySession'])->name('schedules.sessions.destroy');

    // ROUTE: Jam Pembelajaran (Bel)
    Route::post('/schedules/learning', [ScheduleController::class, 'storeLearning'])->name('schedules.learning.store');
    
    Route::post('/schedules/learning/copy', [ScheduleController::class, 'copyLearningDay'])->name('schedules.learning.copy');
    Route::get('/kiosk/server-time', [KioskController::class, 'serverTime'])->name('kiosk.server-time');

    Route::delete('/schedules/learning/{id}', [ScheduleController::class, 'destroyLearning'])->name('schedules.learning.destroy');
    Route::post('/schedules/learning/settings', [ScheduleController::class, 'updateSettings'])->name('schedules.learning.settings');
    Route::post('/schedules/learning/{id}/toggle', [ScheduleController::class, 'toggleLearning'])->name('schedules.learning.toggle');
    Route::put('/schedules/learning/{id}', [ScheduleController::class, 'updateLearning'])->name('schedules.learning.update');

    // =========================================================================
    // BEBAN MENGAJAR (PRASYARAT JADWAL)
    // =========================================================================
    Route::get('teaching-loads/template', [\App\Http\Controllers\TeachingLoadController::class, 'template'])->name('teaching-loads.template');
    Route::get('teaching-loads/export', [\App\Http\Controllers\TeachingLoadController::class, 'export'])->name('teaching-loads.export');
    Route::post('teaching-loads/import', [\App\Http\Controllers\TeachingLoadController::class, 'import'])->name('teaching-loads.import');
    Route::delete('teaching-loads/mass-destroy', [\App\Http\Controllers\TeachingLoadController::class, 'massDestroy'])->name('teaching-loads.mass-destroy');
    Route::resource('teaching-loads', \App\Http\Controllers\TeachingLoadController::class)->only(['index', 'store', 'update', 'destroy']);
    
    // =========================================================================
    // SLOT WAKTU (PRASYARAT JADWAL)
    // =========================================================================
    Route::get('timeslots/template', [\App\Http\Controllers\TimeslotController::class, 'template'])->name('timeslots.template');
    Route::get('timeslots/export', [\App\Http\Controllers\TimeslotController::class, 'export'])->name('timeslots.export');
    Route::post('timeslots/import', [\App\Http\Controllers\TimeslotController::class, 'import'])->name('timeslots.import');
    Route::post('timeslots/reset', [\App\Http\Controllers\TimeslotController::class, 'reset'])->name('timeslots.reset');
    // PERBAIKAN: Tambahkan 'update' di dalam array only[]
    Route::resource('timeslots', \App\Http\Controllers\TimeslotController::class)->only(['index', 'store', 'update', 'destroy']);

    // =========================================================================
    // TIMETABLE / GENERATE JADWAL PELAJARAN
    // =========================================================================
     Route::prefix('timetable')->name('timetable.')->group(function () {
        Route::get('/', [TimetableController::class, 'index'])->name('index');
        Route::post('/generate', [TimetableController::class, 'generate'])->name('generate');
        Route::post('/reset', [TimetableController::class, 'reset'])->name('reset');
        
        // Route untuk Drag and Drop
        Route::post('/place', [TimetableController::class, 'placeUnassigned'])->name('place');
        Route::post('/move', [TimetableController::class, 'moveSchedule'])->name('move');
        Route::post('/remove', [TimetableController::class, 'removeSchedule'])->name('remove');
        
        Route::get('/export/class/{id}', [TimetableController::class, 'exportClass'])->name('export.class');
        Route::get('/export/teacher/{id}', [TimetableController::class, 'exportTeacher'])->name('export.teacher');

        // Route untuk Import Jadwal dari luar aplikasi
        Route::post('/import', [TimetableController::class, 'import'])->name('import');
        Route::get('/template', [TimetableController::class, 'importTemplate'])->name('template');
    });

        // =========================================================================
        // INPUT JADWAL MANDIRI GURU
        // =========================================================================
        Route::prefix('teacher/timetable')->name('teacher.timetable.')->group(function () {
            Route::get('/', [\App\Http\Controllers\TimetableController::class, 'mySchedule'])->name('index');
            Route::post('/save-ajax', [\App\Http\Controllers\TimetableController::class, 'saveMyScheduleAjax'])->name('save_ajax');
            
            // TAMBAHAN: Route Export Excel & PDF
            Route::get('/export-excel', [\App\Http\Controllers\TimetableController::class, 'exportMyScheduleExcel'])->name('export_excel');
            Route::get('/export-pdf', [\App\Http\Controllers\TimetableController::class, 'exportMySchedulePdf'])->name('export_pdf');
    });

        // INPUT JADWAL MANDIRI (VERSI ADMIN)
        Route::prefix('admin/timetable-manual')->name('admin.timetable_manual.')->group(function () {
            Route::get('/', [\App\Http\Controllers\TimetableController::class, 'adminPerTeacher'])->name('index');
            Route::post('/save-ajax', [\App\Http\Controllers\TimetableController::class, 'adminSavePerTeacherAjax'])->name('save_ajax');
    });
   
    // =========================================================================
    //  CBT & UJIAN (ADMIN/GURU) - REFACTORED ROUTES
    // =========================================================================
    Route::prefix('cbt')->name('cbt.')->group(function () {    
        
        // --- 1. EVENT / FOLDER (Ditangani oleh CbtEventController) ---
        Route::get('/', [CbtEventController::class, 'index'])->name('index');
        Route::post('/events', [CbtEventController::class, 'store'])->name('events.store');
        Route::get('/events/{id}', [CbtEventController::class, 'show'])->name('events.show');
        Route::put('/events/{id}', [CbtEventController::class, 'update'])->name('events.update');
        Route::delete('/events/{id}', [CbtEventController::class, 'destroy'])->name('events.destroy');

        // --- 2. UJIAN UTAMA (CRUD & Status) ---
        Route::get('/exam/create', [CbtController::class, 'create'])->name('create');
        Route::post('/exam', [CbtController::class, 'store'])->name('store');
        Route::get('/exam/{exam}/edit', [CbtController::class, 'edit'])->name('edit');
        Route::put('/exam/{exam}', [CbtController::class, 'update'])->name('update');
        Route::delete('/exam/{exam}', [CbtController::class, 'destroy'])->name('destroy');
        Route::post('/exams/{id}/toggle-status', [CbtController::class, 'toggleStatus'])->name('toggle_status');
        Route::post('/exams/{id}/toggle-score', [CbtController::class, 'toggleScoreVisibility'])->name('toggle_score');
        Route::post('/exams/{id}/clone', [CbtController::class, 'cloneExam'])->name('clone');

        // --- 3. KARTU & HASIL GLOBAL ---
        Route::get('/cards', [CbtController::class, 'cardIndex'])->name('cards.index');
        Route::get('/cards/print', [CbtController::class, 'printCards'])->name('cards.print');
        Route::get('/results', [CbtAnalysisController::class, 'results'])->name('results');

        // --- 4. REKAP & ANALISIS ---
        Route::get('/recap/{id}', [CbtAnalysisController::class, 'recap'])->name('recap');
        Route::get('/analysis/{id}', [CbtAnalysisController::class, 'analysis'])->name('analysis');
        Route::get('/analysis/{id}/print', [CbtAnalysisController::class, 'printAnalysis'])->name('analysis.print');        
        Route::get('/recap/{exam}/{student}/detail', [CbtAnalysisController::class, 'resultDetail'])->name('result.detail');
        Route::post('/recap/{exam}/retake/{student}', [CbtMonitoringController::class, 'allowRetake'])->name('student.retake'); // Menggunakan Monitoring Controller karena ini aksi proctoring       
        Route::post('/recap/{id}/sync', [CbtAnalysisController::class, 'syncToGradebook'])->name('sync_grades');
        Route::get('/export/{id}/{type}', [CbtAnalysisController::class, 'export'])->name('export');
        Route::post('/grade-essay', [CbtAnalysisController::class, 'gradeEssay'])->name('grade_essay');
        
        // --- 5. MANAJEMEN SOAL ---
        Route::get('/exam/{exam}/questions', [CbtQuestionController::class, 'manageQuestions'])->name('questions.manage');
        Route::post('/exam/{exam}/questions', [CbtQuestionController::class, 'storeQuestion'])->name('questions.store');
        Route::put('/questions/{question}/update', [CbtQuestionController::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/questions/{id}', [CbtQuestionController::class, 'destroyQuestion'])->name('questions.destroy');
        Route::get('/exam/{exam}/questions/print', [CbtQuestionController::class, 'printQuestions'])->name('questions.print');
        Route::get('/exam/{exam}/export-questions', [CbtQuestionController::class, 'exportQuestions'])->name('questions.export_excel');
        Route::post('/exam/{exam}/import', [CbtQuestionController::class, 'importQuestions'])->name('questions.import');
        Route::get('/questions/template', [CbtQuestionController::class, 'downloadTemplate'])->name('questions.template');
        Route::post('/exam/{exam}/refresh-token', [CbtController::class, 'refreshToken'])->name('refresh_token');
        Route::delete('/exam/{exam}/questions/bulk-delete', [CbtQuestionController::class, 'bulkDelete'])->name('questions.bulk_delete');
        Route::put('/exam/{exam}/questions/bulk-weight', [CbtQuestionController::class, 'bulkWeight'])->name('questions.bulk_weight');

        // --- 6. PREVIEW & WORD ---
        Route::get('/exam/{exam}/preview', [CbtController::class, 'preview'])->name('preview');
        Route::get('/exam/{exam}/export-word', [CbtController::class, 'exportWord'])->name('export_word');
        
        // --- 7. MONITORING ---
        Route::get('/monitoring/{exam_id}', [CbtMonitoringController::class, 'monitoring'])->name('monitoring');
        Route::post('/reset/{exam}/{student}', [CbtMonitoringController::class, 'resetExam'])->name('reset');
        Route::get('/monitoring/{id}/data', [CbtMonitoringController::class, 'getMonitoringData'])->name('monitoring_data');
        Route::post('/monitoring/{id}/auto-token', [CbtMonitoringController::class, 'autoRotateToken'])->name('auto_token');
        Route::get('/monitoring/{exam}/{student}/photos', [CbtMonitoringController::class, 'getStudentPhotos'])->name('monitoring.photos');
        Route::post('/monitoring/{exam_id}/send-message', [CbtMonitoringController::class, 'sendMessage'])->name('monitoring.send_message');
        Route::post('/monitoring/{exam}/{student}/extra-time', [CbtMonitoringController::class, 'addExtraTime'])->name('monitoring.extra_time');
        Route::post('/monitoring/{exam}/{student}/force-submit', [CbtMonitoringController::class, 'forceSubmitStudent'])->name('monitoring.force_submit');
        Route::post('/monitoring/{exam_id}/force-submit-all', [CbtMonitoringController::class, 'forceSubmitAll'])->name('monitoring.force_submit_all');

        // --- 8. BANK SOAL INTEGRASI ---        
        Route::post('/exam/{exam}/pull-from-bank', [CbtBankController::class, 'importToExam'])->name('import_from_bank');
        Route::post('/exam/{exam}/export-to-bank', [CbtBankController::class, 'storeFromExam'])->name('export_to_bank');
    
        // --- 9. ADMINISTRASI (CETAK HADIR & BERITA ACARA) ---
        Route::get('/{id}/attendance', [CbtController::class, 'attendanceList'])->name('attendance');
        Route::get('/{id}/minutes', [CbtController::class, 'minutes'])->name('minutes');
    });

     // === BANK SOAL TERPUSAT (Gudang Soal) Berbasis Folder ===
    Route::prefix('bank-soal')->name('bank.')->group(function() {
        
        // 1. MANAJEMEN FOLDER
        Route::get('/', [CbtBankController::class, 'indexFolder'])->name('index'); // Dashboard Folder
        Route::post('/folder', [CbtBankController::class, 'storeFolder'])->name('folder.store');
        Route::put('/folder/{id}', [CbtBankController::class, 'updateFolder'])->name('folder.update'); 
        Route::delete('/folder/{id}', [CbtBankController::class, 'destroyFolder'])->name('folder.destroy');
        Route::get('/folder/{id}', [CbtBankController::class, 'showFolder'])->name('show'); // Isi Folder (Daftar Mapel)

        // 2. MANAJEMEN BANK SOAL (MAPEL) DI DALAM FOLDER
        Route::get('/folder/{folder_id}/create-mapel', [CbtBankController::class, 'createBank'])->name('create');
        Route::post('/store-mapel', [CbtBankController::class, 'store'])->name('store');
        Route::put('/mapel/{id}', [CbtBankController::class, 'update'])->name('update'); 
        Route::delete('/mapel/{id}', [CbtBankController::class, 'destroy'])->name('destroy');

        // 3. MANAJEMEN BUTIR SOAL (Manage, Print, Export, Import)
        Route::get('/mapel/{id}/manage', [CbtBankController::class, 'manage'])->name('manage');
        Route::post('/mapel/{id}/questions', [CbtBankController::class, 'storeQuestion'])->name('questions.store');       
        Route::put('/questions/{id}', [CbtBankController::class, 'updateQuestion'])->name('questions.update');     
        Route::delete('/questions/{id}', [CbtBankController::class, 'destroyQuestion'])->name('questions.destroy');  
        
        // --- BULK ACTION ---
        Route::delete('/mapel/{id}/questions/bulk-delete', [CbtBankController::class, 'bulkDelete'])->name('questions.bulk_delete');
        Route::put('/mapel/{id}/questions/bulk-weight', [CbtBankController::class, 'bulkWeight'])->name('questions.bulk_weight');
        
        // --- PREVIEW & EXPORT ---
        Route::get('/mapel/{id}/preview', [CbtBankController::class, 'preview'])->name('preview');
        Route::get('/mapel/{id}/export-word', [CbtBankController::class, 'exportWord'])->name('export_word');
        Route::get('/mapel/{id}/questions/print', [CbtBankController::class, 'printQuestions'])->name('questions.print');
        Route::get('/mapel/{id}/export', [CbtBankController::class, 'exportQuestions'])->name('questions.export');
        
        // --- IMPORT ---
        Route::post('/mapel/{id}/import', [CbtBankController::class, 'importQuestions'])->name('questions.import');
        Route::get('/questions/template', [CbtBankController::class, 'downloadTemplate'])->name('questions.template');
    });

    // Kedisiplinan & Penilaian
    Route::get('/scan', [AttendanceSiswaController::class, 'showScanner'])->name('scan.show');
    Route::post('/scan', [AttendanceSiswaController::class, 'processScan'])->name('scan.process');
    
    // =========================================================================
    // --- SISTEM IZIN KELUAR (GURU PIKET) ---
    // =========================================================================
    Route::prefix('permit')->name('permit.')->group(function() {
        Route::get('/', [StudentPermitController::class, 'index'])->name('index');
        Route::get('/history', [StudentPermitController::class, 'history'])->name('history');
        Route::get('/analytics', [StudentPermitController::class, 'analytics'])->name('analytics');
        
        //--- Cetak & Export
        Route::get('/print', [StudentPermitController::class, 'print'])->name('print');
        Route::get('/export', [StudentPermitController::class, 'export'])->name('export');        
        Route::post('/scan', [StudentPermitController::class, 'scan'])->name('scan');
        Route::post('/store', [StudentPermitController::class, 'store'])->name('store');
        Route::post('/{id}/return', [StudentPermitController::class, 'manualReturn'])->name('manual_return');
        Route::get('/{id}/slip', [StudentPermitController::class, 'printSlip'])->name('slip');    

        //--- E-Jurnal Piket, Inval, Buku Tamu, & Jadwal Piket
        Route::get('/schedules', [PiketController::class, 'schedulesIndex'])->name('schedules');
        Route::post('/schedules', [PiketController::class, 'schedulesStore'])->name('schedules.store');
        Route::delete('/schedules/{id}', [PiketController::class, 'schedulesDestroy'])->name('schedules.destroy');
        Route::post('/journal/save', [PiketController::class, 'saveJournal'])->name('journal.save');
        Route::post('/inval/store', [PiketController::class, 'storeInval'])->name('inval.store');
        Route::put('/inval/{id}', [PiketController::class, 'updateInval'])->name('inval.update');
        Route::delete('/inval/{id}', [PiketController::class, 'destroyInval'])->name('inval.destroy');
        Route::post('/guest/store', [PiketController::class, 'storeGuest'])->name('guest.store');
        Route::post('/guest/{id}/checkout', [PiketController::class, 'checkoutGuest'])->name('guest.checkout');
        Route::delete('/guest/{id}', [PiketController::class, 'destroyGuest'])->name('guest.destroy');
        Route::get('/journal/print', [PiketController::class, 'printJournal'])->name('journal.print');
    });

      // Rute Monitoring Pemulihan Poin (Amnesti & Decay)
    Route::prefix('admin/discipline/recovery')->name('recovery.')->group(function () {
        Route::get('/', [RecoveryController::class, 'index'])->name('index');
        Route::post('/store', [RecoveryController::class, 'store'])->name('store');
        Route::post('/trigger-decay', [RecoveryController::class, 'triggerAutoDecay'])->name('trigger_decay');
    });
    
    // Rute Tutup Buku Poin (Reset Tahunan)
    Route::prefix('admin/points-reset')->name('admin.points_reset.')->group(function () {
        Route::get('/', [PointResetController::class, 'index'])->name('index');
        Route::post('/submit', [PointResetController::class, 'resetYearlyPoints'])->name('submit');
    });

    // Catatan Disiplin Utama
    Route::resource('discipline', DisciplineController::class)->only(['index', 'store', 'destroy']);
    Route::resource('discipline-types', DisciplineTypeController::class)->only(['index', 'store', 'destroy']);
    Route::get('/discipline/analytics', [DisciplineController::class, 'analytics'])->name('discipline.analytics');
    Route::get('/discipline/sp-print/{id}', [DisciplineController::class, 'spPrint'])->name('discipline.sp_print');
    
     // E-RAPOR & PENILAIAN
        Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
        Route::get('/grades/input', [GradeController::class, 'create'])->name('grades.create');
        Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
        Route::get('/grades/template', [GradeController::class, 'downloadTemplate'])->name('grades.template');
        Route::get('/grades/template-student', [GradeController::class, 'downloadStudentTemplate'])->name('grades.template_student');
        Route::get('/grades/template-leger', [GradeController::class, 'downloadTemplateLeger'])->name('grades.template_leger');
        Route::post('/grades/import', [GradeController::class, 'importGrades'])->name('grades.import');
        Route::post('/grades/import-student', [GradeController::class, 'importStudentGrades'])->name('grades.import_student');
        Route::post('/grades/import-leger', [GradeController::class, 'importLeger'])->name('grades.import_leger');
        Route::get('/grades/students/{class_id}', [GradeController::class, 'getStudentsByClass'])->name('grades.get_students');
        Route::get('/grades/input-student', [GradeController::class, 'createByStudent'])->name('grades.create_by_student');
        Route::post('/grades/store-student', [GradeController::class, 'storeByStudent'])->name('grades.store_by_student');
        Route::get('/grades/list', [GradeController::class, 'listStudents'])->name('grades.list');
        Route::get('/grades/print-all/{class_id}', [GradeController::class, 'printAll'])->name('grades.print_all');
        Route::get('/report-card/{student_id}', [GradeController::class, 'reportCard'])->name('grades.report');

      // Perpustakaan
    Route::prefix('library')->name('library.')->group(function () {
        Route::get('/dashboard', [LibraryDashboardController::class, 'index'])->name('dashboard');
        Route::post('/books/import', [BookController::class, 'import'])->name('books.import');
        Route::post('/books/categories/store-ajax', [BookController::class, 'storeCategoryAjax'])->name('books.categories.ajax');
        
        // Check Siswa (tanpa prefix library ganda)
        Route::post('/dashboard/check-student', [LibraryDashboardController::class, 'checkStudent'])
                ->name('dashboard.checkStudent');
        Route::resource('books', BookController::class); 
        Route::get('/circulation', [LibraryCirculationController::class, 'index'])->name('circulation.index');
        Route::post('/circulation/search-student', [LibraryCirculationController::class, 'searchStudent'])->name('circulation.searchStudent');
        Route::post('/circulation/search-book', [LibraryCirculationController::class, 'searchBook'])->name('circulation.searchBook');
        Route::post('/circulation/borrow', [LibraryCirculationController::class, 'store'])->name('circulation.store');
        Route::post('/circulation/return', [LibraryCirculationController::class, 'returnBook'])->name('circulation.return');
        Route::get('/circulation/{id}/slip', [LibraryCirculationController::class, 'printSlip'])->name('circulation.slip');
     
          // ROUTE PEMINJAMAN MASSAL BUKU PAKET
        Route::get('/circulation/bulk', [LibraryCirculationController::class, 'bulkBorrow'])->name('circulation.bulk_borrow');
        Route::post('/circulation/bulk', [LibraryCirculationController::class, 'storeBulk'])->name('circulation.storeBulk');
     
         // ROUTE PEMINJAMAN PAKET INDIVIDU (1 Siswa -> Banyak Buku)
        Route::get('/circulation/student-bulk', [LibraryCirculationController::class, 'studentBorrow'])->name('circulation.student_borrow');
        Route::post('/circulation/student-bulk', [LibraryCirculationController::class, 'storeStudentBulk'])->name('circulation.storeStudentBulk');

        // ALAT BANTU & CETAK
        Route::controller(LibraryToolsController::class)->prefix('tools')->name('tools.')->group(function () {
            Route::get('/', 'index')->name('index');             
            Route::get('/print-card', 'printCard')->name('print-card');            
            Route::get('/print-label', 'printBookLabel')->name('print-book-label');            
            Route::get('/report', 'generateReport')->name('report');

          // ROUTE BEBAS PUSTAKA & API SISWA
            Route::get('/bebas-pustaka', 'bebasPustaka')->name('bebas_pustaka');
            Route::get('/api/check-clearance', 'checkClearanceApi')->name('checkClearanceApi');
            Route::get('/print-clearance/{id}', 'printClearance')->name('printClearance');
            Route::get('/api/students-by-class/{class_id}', 'getStudentsByClass')->name('getStudentsByClass');
        });   
        
        // API TAMBAHAN UNTUK SCANNER KERANJANG PADA PEMINJAMAN INDIVIDU
        Route::get('/tools/api/book-by-code', [LibraryCirculationController::class, 'getBookByCode'])->name('tools.bookByCode');

        // ─── FITUR 4: PERPANJANGAN PEMINJAMAN ───────────────────────────────
        Route::post('/circulation/extend', [LibraryCirculationController::class, 'extendBorrowing'])->name('circulation.extend');

        // ─── FITUR 2: PROFIL ANGGOTA / RIWAYAT PER SISWA ────────────────────
        Route::get('/members/search', [\App\Http\Controllers\LibraryMemberController::class, 'search'])->name('members.search');
        Route::get('/members/{student}', [\App\Http\Controllers\LibraryMemberController::class, 'show'])->name('members.show');

        // ─── FITUR 3: MANAJEMEN DENDA ────────────────────────────────────────
        Route::get('/fines', [\App\Http\Controllers\LibraryFineController::class, 'index'])->name('fines.index');
        Route::post('/fines/{borrowing}/pay', [\App\Http\Controllers\LibraryFineController::class, 'markPaid'])->name('fines.pay');
        Route::post('/fines/{borrowing}/unpay', [\App\Http\Controllers\LibraryFineController::class, 'markUnpaid'])->name('fines.unpay');

        // ─── FITUR 5: RESERVASI BUKU ─────────────────────────────────────────
        Route::get('/reservations', [\App\Http\Controllers\LibraryReservationController::class, 'index'])->name('reservations.index');
        Route::post('/reservations', [\App\Http\Controllers\LibraryReservationController::class, 'store'])->name('reservations.store');
        Route::post('/reservations/{reservation}/cancel', [\App\Http\Controllers\LibraryReservationController::class, 'cancel'])->name('reservations.cancel');
    });
        
        // ROUTE ADMIN LITERASI (MONITORING)      
         Route::prefix('admin/literacy')->name('admin.literacy.')->group(function() {
            Route::get('/', [App\Http\Controllers\AdminLiteracyController::class, 'index'])->name('index');
            Route::post('/{id}/verify', [App\Http\Controllers\AdminLiteracyController::class, 'verify'])->name('verify');
            Route::post('/{id}/reject', [App\Http\Controllers\AdminLiteracyController::class, 'reject'])->name('reject');
            Route::delete('/{id}', [App\Http\Controllers\AdminLiteracyController::class, 'destroy'])->name('destroy');
    });

   // Manajemen Kelulusan
    Route::prefix('admin/graduation')->name('admin.graduation.')->group(function() {
        Route::get('/', [GraduationController::class, 'adminIndex'])->name('index');
        Route::post('/store', [GraduationController::class, 'store'])->name('store'); 
        Route::post('/bulk-update', [GraduationController::class, 'bulkUpdate'])->name('bulk_update');
        Route::post('/set-date', [GraduationController::class, 'setGlobalDate'])->name('set_date');
        Route::post('/import', [GraduationController::class, 'import'])->name('import');
        Route::post('/auto-generate', [GraduationController::class, 'autoGenerate'])->name('auto_generate');
        Route::get('/template', [GraduationController::class, 'downloadTemplate'])->name('template');
        Route::post('/process-alumni', [GraduationController::class, 'processAlumni'])->name('process_alumni');
        Route::post('/settings', [GraduationController::class, 'saveSettings'])->name('save_settings');
        Route::post('/bulk-skl', [\App\Http\Controllers\GraduationController::class, 'bulkSetSklNumber'])->name('bulk_skl');
    });    
    
    // Route Admin Alumni
    Route::prefix('admin/alumni')->name('admin.alumni.')->group(function() {
        Route::get('/testimonials', [AdminAlumniController::class, 'testimonials'])->name('testimonials');
        Route::get('/export/pdf', [AdminAlumniController::class, 'exportPdf'])->name('export_pdf');
        Route::get('/import', [AdminAlumniController::class, 'import'])->name('import');
        Route::post('/import', [AdminAlumniController::class, 'processImport'])->name('import.process');
        Route::get('/template', [AdminAlumniController::class, 'downloadTemplate'])->name('template');
        Route::get('/', [AdminAlumniController::class, 'index'])->name('index'); 
        Route::get('/{id}/edit', [AdminAlumniController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminAlumniController::class, 'update'])->name('update');
        Route::get('/{id}', [AdminAlumniController::class, 'show'])->name('show');
    });

    // Ekstrakurikuler
    Route::prefix('extracurriculars')->name('extracurriculars.')->group(function () {
        Route::get('/', [ExtracurricularController::class, 'index'])->name('index');
        Route::post('/', [ExtracurricularController::class, 'store'])->name('store');
        Route::put('/{id}', [ExtracurricularController::class, 'update'])->name('update');
        Route::delete('/{id}', [ExtracurricularController::class, 'destroy'])->name('destroy');
        Route::get('/members', [ExtracurricularController::class, 'members'])->name('members');
        Route::post('/members', [ExtracurricularController::class, 'storeMember'])->name('members.store');
        Route::delete('/members/{id}', [ExtracurricularController::class, 'destroyMember'])->name('members.destroy');
        Route::get('/reports', [ExtracurricularController::class, 'reports'])->name('reports');
        Route::get('/reports/export', [ExtracurricularController::class, 'exportReports'])->name('reports.export');
    });

    // Pengumuman & Pengaturan (TERMASUK KALENDER PENDIDIKAN DI SINI)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::post('/announcements/send', [AnnouncementController::class, 'sendNotification'])->name('announcements.send');
    Route::get('/agendas', [AnnouncementController::class, 'agendas'])->name('agendas.index'); 
    Route::post('/agendas', [AnnouncementController::class, 'storeAgenda'])->name('agendas.store');
    Route::delete('/agendas/{id}', [AnnouncementController::class, 'destroyAgenda'])->name('agendas.destroy');
    
    // --- ROUTE KALENDER PENDIDIKAN ---
    Route::prefix('admin/academic-calendar')->name('admin.academic-calendar.')->group(function() {
        Route::get('/', [AcademicCalendarController::class, 'index'])->name('index');        
        Route::post('/', [AcademicCalendarController::class, 'store'])->name('store');
        Route::put('/{id}', [AcademicCalendarController::class, 'update'])->name('update');
        Route::delete('/{id}', [AcademicCalendarController::class, 'destroy'])->name('destroy');
    });

    // --- ROUTE PENGATURAN JAM MESIN ABSEN ---   
    Route::prefix('admin/attendance-config')->name('admin.attendance-config.')->group(function() {
        Route::get('/', [AttendanceConfigController::class, 'index'])->name('index');
        Route::put('/', [AttendanceConfigController::class, 'update'])->name('update');
    });  

    Route::get('/settings/academic', [AcademicYearController::class, 'index'])->name('settings.academic.index');
    Route::post('/settings/academic', [AcademicYearController::class, 'store'])->name('settings.academic.store');
    Route::patch('/settings/academic/{id}/activate', [AcademicYearController::class, 'activate'])->name('settings.academic.activate');
    Route::delete('/settings/academic/{id}', [AcademicYearController::class, 'destroy'])->name('settings.academic.destroy');

    // Laporan & Supervisi
    Route::get('/admin/system-analytics', [\App\Http\Controllers\SystemAnalyticsController::class, 'index'])->name('system-analytics.index');
    Route::get('/admin/system-analytics/print', [\App\Http\Controllers\SystemAnalyticsController::class, 'print'])->name('system-analytics.print');
    
    Route::get('/reports/principal', [\App\Http\Controllers\PrincipalReportController::class, 'index'])->name('reports.principal');
    Route::get('/reports/principal/print', [\App\Http\Controllers\PrincipalReportController::class, 'print'])->name('reports.principal.print');
    Route::get('/reports/principal/teacher/{id}', [\App\Http\Controllers\PrincipalReportController::class, 'showTeacher'])->name('reports.principal.teacher');
    Route::get('/reports/principal/teacher/{id}/print', [\App\Http\Controllers\PrincipalReportController::class, 'printTeacher'])->name('reports.principal.teacher.print');
    
    Route::get('/reports/teaching-journal', [ReportController::class, 'teachingJournal'])->name('reports.teaching_journal');
    Route::get('/reports/daily/print', [ReportController::class, 'printDaily'])->name('reports.printDaily');
    Route::get('/reports/daily', [ReportController::class, 'dailyReport'])->name('reports.daily');
    Route::post('/reports/manual-entry', [ReportController::class, 'storeManualEntry'])->name('reports.storeManual');
    
    Route::get('/reports/export-daily', [ReportController::class, 'exportDaily'])->name('reports.exportDaily');
    Route::put('/reports/attendance/{attendance}', [ReportController::class, 'updateAttendance'])->name('reports.update');
    Route::get('/reports/religious/print', [ReportController::class, 'printReligious'])->name('reports.printReligious');
    Route::get('/reports/religious', [ReportController::class, 'religiousReport'])->name('reports.religious');
    Route::delete('/reports/religious', [ReportController::class, 'destroyReligious'])->name('reports.destroyReligious');
    Route::get('/reports/export-religious', [ReportController::class, 'exportReligious'])->name('reports.exportReligious');
    Route::post('/reports/bulk-alpha', [ReportController::class, 'bulkAlpha'])->name('reports.bulkAlpha');
    
    // API Helper untuk Checklist Per Kelas
    Route::get('/reports/api/students-by-class', [ReportController::class, 'getStudentsByClass'])->name('reports.getStudentsByClass');
    // Action Simpan Checklist
    Route::post('/reports/store-class', [ReportController::class, 'storeClassAttendance'])->name('reports.storeClass');

   // Route Admin PPDB
    // Route Admin PPDB
    Route::prefix('admin/ppdb')->name('admin.ppdb.')->group(function () {
        Route::get('/', [AdminPpdbController::class, 'index'])->name('index');
        Route::get('/selection', [AdminPpdbController::class, 'index'])->name('selection'); 
        Route::get('/reports', [AdminPpdbController::class, 'reports'])->name('reports');
        Route::get('/reports/export-excel', [AdminPpdbController::class, 'exportExcel'])->name('export.excel');
        Route::get('/reports/print-recap', [AdminPpdbController::class, 'printRecap'])->name('print.recap');
        Route::get('/reports/print-mass-letters', [AdminPpdbController::class, 'printMassLetters'])->name('print.mass_letters');
        
        // --- TAMBAHAN CETAK & EXCEL KELAS ---
        Route::get('/reports/print-class-distribution', [AdminPpdbController::class, 'printClassDistribution'])->name('print.class_distribution');
        Route::get('/reports/export-class-distribution', [AdminPpdbController::class, 'exportClassDistributionExcel'])->name('export.class_distribution');
               
        Route::get('/print-mpls', [AdminPpdbController::class, 'printMplsCards'])->name('print_mpls');
        
        // Aksi Massal & Pengaturan
        Route::post('/set-schedule', [AdminPpdbController::class, 'setSchedule'])->name('set_schedule');
        Route::post('/set-active-year', [AdminPpdbController::class, 'setActiveYear'])->name('set_active_year');
        Route::post('/archive-period', [AdminPpdbController::class, 'archivePeriod'])->name('archive_period');
        Route::post('/bulk-update-status', [AdminPpdbController::class, 'bulkUpdateStatus'])->name('bulk_update_status');
        Route::post('/bulk-promote', [AdminPpdbController::class, 'bulkPromote'])->name('bulk_promote');
        Route::post('/auto-distribute', [AdminPpdbController::class, 'autoDistributeAndPromote'])->name('auto_distribute');

        // Aksi Spesifik per ID
        Route::post('/{id}/promote', [AdminPpdbController::class, 'promoteToStudent'])->name('promote');     
        Route::get('/{id}/show', [AdminPpdbController::class, 'show'])->name('show');
        Route::patch('/{id}/status', [AdminPpdbController::class, 'updateStatus'])->name('update_status');
        Route::delete('/{id}', [AdminPpdbController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/print', [AdminPpdbController::class, 'print'])->name('print');
    });

    // Persuratan
     Route::prefix('letters')->name('letters.')->group(function () {
        Route::resource('incoming', LetterIncomingController::class)->except(['show']);
        Route::get('outgoing/generate-number', [LetterOutgoingController::class, 'generateNumberAjax'])->name('outgoing.generate-number');
        Route::patch('outgoing/{id}/quick-update-nomor', [LetterOutgoingController::class, 'quickUpdateNomor'])->name('outgoing.quick-update-nomor');
        Route::get('outgoing/export-excel', [LetterOutgoingController::class, 'exportExcel'])->name('outgoing.export-excel');
        Route::get('outgoing/print-agenda', [LetterOutgoingController::class, 'printAgenda'])->name('outgoing.print-agenda');
        Route::resource('outgoing', LetterOutgoingController::class)->except(['show']); 
        Route::get('spt/{id}/print', [SptController::class, 'print'])->name('spt.print');
        Route::resource('spt', SptController::class)->except(['show']);
    });
    Route::get('sppd/dashboard', [SppdController::class, 'dashboard'])->name('sppd.dashboard');
    Route::get('sppd/{id}/print', [SppdController::class, 'print'])->name('sppd.print');
    Route::get('sppd/{id}/print-spj', [SppdController::class, 'printSpj'])->name('sppd.print-spj');
    Route::patch('sppd/{id}/status', [SppdController::class, 'updateStatus'])->name('sppd.update-status');
    Route::resource('sppd', SppdController::class)->except(['show']);

    // =========================================================================
    //  MANAJEMEN BUKU PENGHUBUNG & PENGADUAN (GURU/ADMIN)
    // =========================================================================
    Route::prefix('communication')->group(function() {
        
        // 1. Buku Penghubung
        Route::resource('liaison', LiaisonBookController::class)->only(['index', 'store', 'destroy']);
        Route::get('/liaison/{id}/call-letter', [LiaisonBookController::class, 'printCallLetter'])->name('liaison.call_letter');
        
        // API untuk mengambil siswa per kelas (Dipakai di Form Create Liaison)
        Route::get('/api/students-by-class/{classId}', [LiaisonBookController::class, 'getStudentsByClass'])
            ->name('liaison.get_students');
            
        // 2. Pengaduan Siswa
        Route::resource('complaints', ComplaintController::class)->only(['index']);
        Route::post('/complaints/{id}/resolve', [ComplaintController::class, 'markAsResolved'])
            ->name('complaints.resolve');

        // API CHAT
        Route::get('/api/chat/contacts', [LiaisonBookController::class, 'getChatContacts'])->name('liaison.chat.contacts');
        Route::get('/api/chat/messages/{studentId}', [LiaisonBookController::class, 'getChatMessages'])->name('liaison.chat.messages');
        Route::post('/api/chat/send', [LiaisonBookController::class, 'sendChatMessage'])->name('liaison.chat.send');
    });

    // =========================================================================
    //  MODUL BIMBINGAN KONSELING (GURU BK)
    // =========================================================================
    Route::prefix('admin/bk')->name('admin.bk.')->group(function () {  
        Route::get('/', [BkTeacherController::class, 'index'])->name('index');

        // ---> bulk <---
        Route::post('/bulk-action', [BkTeacherController::class, 'bulkAction'])->name('bulk_action');
        
        // Detail & Approval
        Route::get('/{id}', [BkTeacherController::class, 'show'])->name('show');
        Route::put('/{id}/status', [BkTeacherController::class, 'updateStatus'])->name('update_status');
        
        // Input Hasil Konseling (Jurnal Rahasia)
        Route::post('/{id}/record', [BkTeacherController::class, 'storeRecord'])->name('store_record');

         // --- ROUTE CHAT BK (SISI GURU) ---
        Route::get('/chat/{id}', [BkTeacherController::class, 'getMessages'])->name('chat.get');
        Route::post('/chat/{id}', [BkTeacherController::class, 'sendMessage'])->name('chat.send');
    });

     // MONITORING 7 KEBIASAAN (GURU)
    Route::get('/teacher/habits', [TeacherHabitController::class, 'index'])->name('teacher.habits.index');
    Route::get('/teacher/habits/leaderboard', [TeacherHabitController::class, 'leaderboard'])->name('teacher.habits.leaderboard');
    Route::get('/teacher/habits/print', [TeacherHabitController::class, 'print'])->name('teacher.habits.print'); 
    Route::get('/teacher/habits/detail/{id}', [TeacherHabitController::class, 'show'])->name('teacher.habits.show');
    Route::post('/teacher/habits/feedback/{id}', [TeacherHabitController::class, 'feedback'])->name('teacher.habits.feedback');
    Route::post('/teacher/habits/bulk-feedback', [TeacherHabitController::class, 'bulkFeedback'])->name('teacher.habits.bulk_feedback');

  // RAMADHAN ADMIN (Rekap Guru)
   Route::prefix('admin/ramadan')->name('admin.ramadan.')->group(function() {
        Route::get('/reports', [RamadanLogController::class, 'adminReport'])->name('reports');
        Route::get('/leaderboard', [RamadanLogController::class, 'leaderboard'])->name('leaderboard'); 
        Route::post('/verify/{id}', [RamadanLogController::class, 'verifyFriday'])->name('verify');
        Route::post('/settings', [RamadanLogController::class, 'updateSettings'])->name('settings.update');
        Route::get('/export-pdf', [RamadanReportController::class, 'exportPdf'])->name('exportPdf');
        Route::get('/export-excel', [\App\Http\Controllers\RamadanReportController::class, 'exportExcel'])->name('exportExcel'); 
    });

      // CRUD Portofolio Guru (Hanya untuk guru yang login mengelola miliknya sendiri)
    Route::prefix('my-portfolio')->name('portfolio.')->group(function () {
        Route::get('/', [\App\Http\Controllers\TeacherPortfolioController::class, 'index'])->name('index');
        
        Route::post('/experience', [\App\Http\Controllers\TeacherPortfolioController::class, 'storeExperience'])->name('exp.store');
        Route::put('/experience/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'updateExperience'])->name('exp.update');
        Route::delete('/experience/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'destroyExperience'])->name('exp.destroy');
        
        Route::post('/material', [\App\Http\Controllers\TeacherPortfolioController::class, 'storeMaterial'])->name('mat.store');
        Route::put('/material/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'updateMaterial'])->name('mat.update');
        Route::delete('/material/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'destroyMaterial'])->name('mat.destroy');
        
        Route::post('/portfolio', [\App\Http\Controllers\TeacherPortfolioController::class, 'storePortfolio'])->name('port.store');
        Route::put('/portfolio/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'updatePortfolio'])->name('port.update');
        Route::delete('/portfolio/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'destroyPortfolio'])->name('port.destroy');
        
        Route::post('/article', [\App\Http\Controllers\TeacherPortfolioController::class, 'storeArticle'])->name('art.store');
        Route::put('/article/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'updateArticle'])->name('art.update');
        Route::delete('/article/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'destroyArticle'])->name('art.destroy');

        Route::post('/education', [\App\Http\Controllers\TeacherPortfolioController::class, 'storeEducation'])->name('edu.store');
        Route::put('/education/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'updateEducation'])->name('edu.update');
        Route::delete('/education/{id}', [\App\Http\Controllers\TeacherPortfolioController::class, 'destroyEducation'])->name('edu.destroy');
    });

    // --- MANAJEMEN TIKET KENDALA APLIKASI (HELPDESK ADMIN) ---
    Route::prefix('admin/help-tickets')->name('admin.help-tickets.')->group(function () {
        Route::get('/', [HelpTicketController::class, 'index'])->name('index');
        Route::put('/{id}', [HelpTicketController::class, 'updateStatus'])->name('update');
        Route::delete('/{id}', [HelpTicketController::class, 'destroy'])->name('destroy');
    });

});

require __DIR__.'/auth.php';