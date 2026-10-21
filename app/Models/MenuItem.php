<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'new_tab' => 'boolean'];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort')->orderBy('id');
    }

    /** Active top-level items of one location, with active children loaded. */
    public static function tree(string $location)
    {
        return static::with(['children' => fn ($q) => $q->where('is_active', true)])
            ->where('location', $location)->whereNull('parent_id')->where('is_active', true)
            ->orderBy('sort')->orderBy('id')->get();
    }

    public function href(): string
    {
        $u = (string) $this->url;
        if ($u === '' || $u === '#') return '#';
        if (preg_match('#^(https?:)?//|^mailto:|^tel:#', $u)) return $u;
        return url('/'.ltrim($u, '/'));
    }
}
