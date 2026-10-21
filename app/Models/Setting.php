<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    /** All settings keyed by name, loaded once per request. */
    public static function all_(): array
    {
        static $rows = null;
        return $rows ??= static::query()->get()->keyBy('key')->all();
    }

    /** Value for the current language, falling back to English. */
    public static function get(string $key, ?string $default = null, ?string $lang = null): ?string
    {
        $row = static::all_()[$key] ?? null;
        if (!$row) return $default;
        if ($lang === 'hi' && $row->value_hi !== null && $row->value_hi !== '') return $row->value_hi;
        return $row->value_en ?? $default;
    }
}
