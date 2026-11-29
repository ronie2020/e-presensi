<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ppdb_registrants', function (Blueprint $table) {
            if (!Schema::hasColumn('ppdb_registrants', 'is_archived')) {
                $table->boolean('is_archived')->default(false)->after('admin_note')->index();
            }
            if (!Schema::hasColumn('ppdb_registrants', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->after('is_archived');
            }
        });

        // Normalisasi format academic_year lama (misal "2026") menjadi "2026/2027"
        $rows = DB::table('ppdb_registrants')
            ->select('id', 'academic_year')
            ->whereNotNull('academic_year')
            ->where('academic_year', 'not like', '%/%')
            ->get();

        foreach ($rows as $row) {
            $yr = trim((string) $row->academic_year);
            if (preg_match('/^\d{4}$/', $yr)) {
                $formatted = $yr . '/' . ((int) $yr + 1);
                DB::table('ppdb_registrants')
                    ->where('id', $row->id)
                    ->update(['academic_year' => $formatted]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_registrants', function (Blueprint $table) {
            if (Schema::hasColumn('ppdb_registrants', 'archived_at')) {
                $table->dropColumn('archived_at');
            }
            if (Schema::hasColumn('ppdb_registrants', 'is_archived')) {
                $table->dropColumn('is_archived');
            }
        });
    }
};
