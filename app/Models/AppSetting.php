<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    protected $primaryKey = 'key';
    protected $keyType    = 'string';
    public $incrementing  = false;

    protected $fillable = ['key', 'value', 'label'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("app_setting_{$key}", function () use ($key, $default) {
            $row = static::find($key);
            return $row ? $row->value : $default;
        });
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("app_setting_{$key}");
    }

    /** Returns time slots (HH:MM) in 30-min steps from booking_start to booking_end. */
    public static function timeSlots(): array
    {
        $start = static::get('booking_start', '07:00');
        $end   = static::get('booking_end',   '21:00');

        $slots   = [];
        $current = Carbon::createFromFormat('H:i', $start);
        $limit   = Carbon::createFromFormat('H:i', $end);

        while ($current <= $limit) {
            $slots[] = $current->format('H:i');
            $current->addMinutes(30);
        }

        return $slots;
    }
}
