<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyStat extends Model
{
    protected $guarded = [];
    // 'day' stays a plain Y-m-d string so lookups by date always match what is stored
}
