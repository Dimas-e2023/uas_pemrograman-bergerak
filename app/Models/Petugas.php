<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Petugas extends Model
{
    protected $table = 'petugas';

    protected $fillable = ['nama', 'jabatan', 'gi_id', 'token', 'aktif'];

    protected static function booted()
    {
        static::creating(function ($petugas) {
            if (empty($petugas->token)) {
                $petugas->token = Str::random(32);
            }
        });
    }

    public function gi()
    {
        return $this->belongsTo(Gi::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }
}
