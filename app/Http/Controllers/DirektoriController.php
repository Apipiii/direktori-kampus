<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Ruang;
use App\Services\BinarySearchTree;
use Illuminate\Http\Request;

class DirektoriController extends Controller
{
    public function index(Request $request)
    {
        $tree = new BinarySearchTree();

        Ruang::with('gedung')->get()->each(function ($ruang) use ($tree) {
            $tree->insert($ruang);
        });

        $kode = $request->query('kode');
        $hasil = null;
        $sudahMencari = filled($kode);

        if ($sudahMencari && ctype_digit((string) $kode)) {
            $hasil = $tree->search((int) $kode);
        }

        return view('direktori.index', [
            'ruangan' => $tree->inOrder(),
            'gedung' => Gedung::withCount('ruang')->get(),
            'hasil' => $hasil,
            'kode' => $kode,
            'sudahMencari' => $sudahMencari,
        ]);
    }

    public function show(Ruang $ruang)
    {
        $ruang->load('gedung');
        return view('direktori.show', compact('ruang'));
    }
}
