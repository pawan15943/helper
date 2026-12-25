<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    private static ?array $rows = null;

    protected static function booted(): void
    {
        // a saved or deleted setting is read fresh on the next call
        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }

    /** All settings keyed by name, loaded once per request. */
    public static function all_(): array
    {
        return static::$rows ??= static::query()->get()->keyBy('key')->all();
    }

    public static function flush(): void
    {
        static::$rows = null;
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
