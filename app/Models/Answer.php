<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One FAQ entry on a service page. Visitor questions point to the answer that covers them. */
class Answer extends Model
{
    protected $guarded = [];
    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function t(string $field, ?string $lang = null): ?string
    {
        $lang ??= app()->getLocale();
        $hi = $this->{$field.'_hi'};
        return ($lang === 'hi' && filled($hi)) ? $hi : $this->{$field.'_en'};
    }
}
