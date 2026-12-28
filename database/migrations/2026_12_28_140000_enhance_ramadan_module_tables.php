<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ramadan_settings')) {
            Schema::create('ramadan_settings', function (Blueprint $table) {
                $table->id();
                $table->string('hijri_label', 60)->default('1448 H / 2027 M');
                $table->date('start_date')->default('2027-02-08');
                $table->unsignedSmallInteger('total_days')->default(30);
                $table->string('default_city', 80)->default('Ciamis');
                $table->boolean('is_open')->default(true);
                $table->unsignedSmallInteger('point_fasting')->default(50);
                $table->unsignedSmallInteger('point_prayer_jamaah')->default(15);
                $table->unsignedSmallInteger('point_prayer_alone')->default(10);
                $table->unsignedSmallInteger('point_tarawih')->default(15);
                $table->unsignedSmallInteger('point_witir')->default(5);
                $table->unsignedSmallInteger('point_dhuha')->default(5);
                $table->unsignedSmallInteger('point_rawatib')->default(5);
                $table->unsignedSmallInteger('point_sedekah')->default(10);
                $table->unsignedSmallInteger('point_tadarus')->default(20);
                $table->unsignedSmallInteger('point_school_activity')->default(15);
                $table->unsignedSmallInteger('point_friday')->default(20);
                $table->unsignedSmallInteger('point_kultum')->default(15);
                $table->unsignedSmallInteger('point_parent_verified')->default(10);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('ramadan_logs')) {
            Schema::table('ramadan_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('ramadan_logs', 'is_exempt')) {
                    $table->boolean('is_exempt')->default(false)->after('is_fasting');
                }
                if (!Schema::hasColumn('ramadan_logs', 'exempt_reason')) {
                    $table->string('exempt_reason', 120)->nullable()->after('is_exempt');
                }
                if (!Schema::hasColumn('ramadan_logs', 'prayer_modes')) {
                    $table->json('prayer_modes')->nullable()->after('prayers');
                }
                if (!Schema::hasColumn('ramadan_logs', 'good_deeds')) {
                    $table->json('good_deeds')->nullable()->after('sunnah_deeds');
                }
                if (!Schema::hasColumn('ramadan_logs', 'school_activities')) {
                    $table->json('school_activities')->nullable()->after('good_deeds');
                }
                if (!Schema::hasColumn('ramadan_logs', 'parent_name')) {
                    $table->string('parent_name', 120)->nullable();
                }
                if (!Schema::hasColumn('ramadan_logs', 'parent_note')) {
                    $table->text('parent_note')->nullable();
                }
                if (!Schema::hasColumn('ramadan_logs', 'parent_signature')) {
                    $table->longText('parent_signature')->nullable();
                }
                if (!Schema::hasColumn('ramadan_logs', 'parent_signed_at')) {
                    $table->timestamp('parent_signed_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ramadan_logs')) {
            Schema::table('ramadan_logs', function (Blueprint $table) {
                $columns = [
                    'is_exempt',
                    'exempt_reason',
                    'prayer_modes',
                    'good_deeds',
                    'school_activities',
                    'parent_name',
                    'parent_note',
                    'parent_signature',
                    'parent_signed_at',
                ];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('ramadan_logs', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        Schema::dropIfExists('ramadan_settings');
    }
};
