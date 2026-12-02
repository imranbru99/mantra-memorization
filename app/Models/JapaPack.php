<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JapaPack extends Model
{
    protected $table = 'japa_packs';

    protected $fillable = ['mantra_name', 'clean_on', 'teacher_name', 'attempts', 'clean', 'count_target', 'stumble'];

    protected $casts = ['clean_on' => 'date', 'clean' => 'boolean'];
}
