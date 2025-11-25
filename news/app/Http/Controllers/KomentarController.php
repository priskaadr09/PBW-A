<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'news_id' => 'required|exists:news,id',
            'nama'    => 'required|max:100',
            'isi'     => 'required'
        ]);

        Komentar::create([
            'news_id' => $request->news_id,
            'nama'    => $request->nama,
            'isi'     => $request->isi,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}
