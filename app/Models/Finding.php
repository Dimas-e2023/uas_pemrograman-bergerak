<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Finding extends Model
{
    protected $fillable = ['inspection_id', 'urutan', 'what', 'who', 'when_date'];

    protected $casts = ['who' => 'array'];
}
