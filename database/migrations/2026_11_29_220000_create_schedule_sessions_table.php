<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedule_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_name', 100); // Contoh: Sesi 1, Sesi 2, Sesi 3
            $table->enum('schedule_type', ['regular', 'special'])->default('regular')->index();
            $table->string('day_name', 30)->nullable()->index(); // Senin, Selasa-Kamis, Jumat, Semua
            $table->date('special_date')->nullable()->index(); // Untuk tanggal khusus
            $table->enum('target_type', ['grade', 'class'])->default('grade');
            $table->string('target_value', 50)->index(); // Misal "7", "8", "9" atau ID kelas
            $table->time('start_in');  // Jam buka absen masuk
            $table->time('end_in');    // Batas tepat waktu (lewat ini = Terlambat)
            $table->time('start_out'); // Jam mulai absen pulang
            $table->time('end_out');   // Batas akhir absen pulang
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_sessions');
    }
};
