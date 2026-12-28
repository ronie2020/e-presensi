<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class RamadanSetting extends Model
{
    use HasFactory;

    protected $table = 'ramadan_settings';

    protected $fillable = [
        'hijri_label',
        'start_date',
        'total_days',
        'default_city',
        'is_open',
        'point_fasting',
        'point_prayer_jamaah',
        'point_prayer_alone',
        'point_tarawih',
        'point_witir',
        'point_dhuha',
        'point_rawatib',
        'point_sedekah',
        'point_tadarus',
        'point_school_activity',
        'point_friday',
        'point_kultum',
        'point_parent_verified',
    ];

    protected $casts = [
        'start_date' => 'date',
        'total_days' => 'integer',
        'is_open' => 'boolean',
        'point_fasting' => 'integer',
        'point_prayer_jamaah' => 'integer',
        'point_prayer_alone' => 'integer',
        'point_tarawih' => 'integer',
        'point_witir' => 'integer',
        'point_dhuha' => 'integer',
        'point_rawatib' => 'integer',
        'point_sedekah' => 'integer',
        'point_tadarus' => 'integer',
        'point_school_activity' => 'integer',
        'point_friday' => 'integer',
        'point_kultum' => 'integer',
        'point_parent_verified' => 'integer',
    ];

    public static function defaults(): array
    {
        return [
            'hijri_label' => '1448 H / 2027 M',
            'start_date' => '2027-02-08',
            'total_days' => 30,
            'default_city' => 'Ciamis',
            'is_open' => true,
            'point_fasting' => 50,
            'point_prayer_jamaah' => 15,
            'point_prayer_alone' => 10,
            'point_tarawih' => 15,
            'point_witir' => 5,
            'point_dhuha' => 5,
            'point_rawatib' => 5,
            'point_sedekah' => 10,
            'point_tadarus' => 20,
            'point_school_activity' => 15,
            'point_friday' => 20,
            'point_kultum' => 15,
            'point_parent_verified' => 10,
        ];
    }

    public static function current(): self
    {
        return Cache::remember('ramadan_setting_current', 300, function () {
            try {
                $setting = self::first();
                if ($setting) {
                    return $setting;
                }

                return self::create(self::defaults());
            } catch (\Throwable $e) {
                return new self(self::defaults());
            }
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('ramadan_setting_current');
    }
}
