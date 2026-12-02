<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoodMark extends Model
{
    protected $table = 'mood_marks';

    protected $fillable = ['mood', 'score', 'at_hour', 'context'];

    protected $casts = [];
}
