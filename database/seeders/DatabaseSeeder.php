<?php

namespace Database\Seeders;

use App\Models\Gedung;
use App\Models\Ruang;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $gedungA = Gedung::create([
            'nama_gedung' => 'Gedung A',
            'deskripsi' => 'Area ruang perkuliahan dan layanan akademik.',
            'fasilitas' => ['Toilet', 'Mushola', 'Area parkir'],
        ]);

        $gedungB = Gedung::create([
            'nama_gedung' => 'Gedung Laboratorium',
            'deskripsi' => 'Area praktikum dan kegiatan laboratorium.',
            'fasilitas' => ['Toilet', 'Ruang tunggu', 'Area parkir'],
        ]);

        $data = [
            [101, 'Ruang Kuliah 1', $gedungA->id, 1, 35, 'Proyektor, papan tulis, AC'],
            [102, 'Ruang Kuliah 2', $gedungA->id, 1, 40, 'Proyektor, papan tulis'],
            [203, 'Ruang Dosen', $gedungA->id, 2, 12, 'Meja kerja, komputer'],
            [301, 'Lab Pemrograman', $gedungB->id, 3, 30, 'Komputer, proyektor, jaringan internet'],
            [302, 'Lab Jaringan', $gedungB->id, 3, 25, 'Komputer, perangkat jaringan'],
        ];

        foreach ($data as [$kode, $nama, $gedungId, $lantai, $kapasitas, $fasilitas]) {
            Ruang::create([
                'kode_ruang' => $kode,
                'nama_ruang' => $nama,
                'gedung_id' => $gedungId,
                'lantai' => $lantai,
                'kapasitas' => $kapasitas,
                'fasilitas' => $fasilitas,
            ]);
        }
    }
}
