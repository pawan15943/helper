<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    public const STATUSES = ['new', 'read', 'done'];

    protected $table = 'feedback';
    protected $guarded = [];
    protected $casts = ['helpful' => 'boolean'];
}
