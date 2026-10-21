<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort')->orderBy('id');
    }

    public function url(): string
    {
        return route('tool', $this->slug);
    }

    public function schemaBlocks(): array
    {
        $d = json_decode($this->schema_json ?? '[]', true);
        return is_array($d) ? $d : [];
    }
}
