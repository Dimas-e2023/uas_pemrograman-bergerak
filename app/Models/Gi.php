<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gi extends Model
{
    protected $fillable = ['nama', 'upt'];

    public function petugas()
    {
        return $this->hasMany(Petugas::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public static function getSorted()
    {
        return static::all()->sortBy(function ($gi) {
            $clean = preg_replace('/^(GI|GIS|GITET|TRS)\s+(\d+k?V\s+)?/i', '', $gi->nama);
            return strtolower(trim($clean) . ' ' . $gi->nama);
        })->values();
    }
}
