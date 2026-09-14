<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gi;
use Illuminate\Http\Request;

class GiController extends Controller
{
    public function index()
    {
        $gis = Gi::withCount('inspections')->get()->sortBy(function ($gi) {
            $clean = preg_replace('/^(GI|GIS|GITET|TRS)\s+(\d+k?V\s+)?/i', '', $gi->nama);
            return strtolower(trim($clean) . ' ' . $gi->nama);
        })->values();

        return view('admin.gi.index', compact('gis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'upt'  => ['required', 'string', 'max:255'],
        ]);

        Gi::create($data);

        return back()->with('success', 'GI berhasil ditambahkan.');
    }
}
