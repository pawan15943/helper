<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A visitor's question from the "Ask a question" box on a service page. */
class Question extends Model
{
    public const STATUSES = ['new', 'answered', 'spam'];

    protected $guarded = [];
    protected $casts = ['notified_at' => 'datetime'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }
}
