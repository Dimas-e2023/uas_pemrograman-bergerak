<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Inspection extends Model
{
    protected $fillable = [
        'kode_akses',
        'petugas_id',
        'nama_pengisi',
        'jabatan_pengisi',
        'gi_id',
        'tanggal_inspeksi',
        'catatan_temuan',
        'nama_penandatangan',
        'ttd_path',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($inspection) {
            if (empty($inspection->kode_akses)) {
                $inspection->kode_akses = Str::random(32);
            }
        });
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class);
    }

    public function gi()
    {
        return $this->belongsTo(Gi::class);
    }

    public function findings()
    {
        return $this->hasMany(Finding::class)->orderBy('urutan');
    }
}
