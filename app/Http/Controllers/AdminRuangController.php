<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminRuangController extends Controller
{
    public function index()
    {
        $ruangan = Ruang::with('gedung')->orderBy('kode_ruang')->get();
        return view('admin.ruang.index', compact('ruangan'));
    }

    public function create()
    {
        $gedung = Gedung::orderBy('nama_gedung')->get();
        return view('admin.ruang.form', ['ruang' => new Ruang(), 'gedung' => $gedung]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Ruang::create($data);

        return redirect()->route('admin.ruang.index')->with('success', 'Data ruang berhasil ditambahkan.');
    }

    public function edit(Ruang $ruang)
    {
        $gedung = Gedung::orderBy('nama_gedung')->get();
        return view('admin.ruang.form', compact('ruang', 'gedung'));
    }

    public function update(Request $request, Ruang $ruang)
    {
        $data = $this->validateData($request, $ruang);
        $ruang->update($data);

        return redirect()->route('admin.ruang.index')->with('success', 'Data ruang berhasil diperbarui.');
    }

    public function destroy(Ruang $ruang)
    {
        $ruang->delete();
        return redirect()->route('admin.ruang.index')->with('success', 'Data ruang berhasil dihapus.');
    }

    private function validateData(Request $request, ?Ruang $ruang = null): array
    {
        return $request->validate([
            'kode_ruang' => [
                'required', 'integer', 'min:1',
                Rule::unique('ruang', 'kode_ruang')->ignore($ruang?->id),
            ],
            'nama_ruang' => ['required', 'string', 'max:120'],
            'gedung_id' => ['required', 'exists:gedung,id'],
            'lantai' => ['required', 'integer', 'min:0'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'fasilitas' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
