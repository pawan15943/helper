<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $guarded = [];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /** YouTube id from a full link (watch?v=, youtu.be/, /embed/, /shorts/) or the bare id. */
    public static function idFrom(?string $s): ?string
    {
        $s = trim((string) $s);
        if (preg_match('~^[A-Za-z0-9_-]{11}$~', $s)) return $s;
        if (preg_match('~(?:v=|youtu\.be/|/embed/|/shorts/|/live/)([A-Za-z0-9_-]{11})~', $s, $m)) return $m[1];
        return null;
    }
}
