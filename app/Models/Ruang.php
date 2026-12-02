<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruang';

    protected $fillable = [
        'kode_ruang', 'nama_ruang', 'gedung_id', 'lantai', 'kapasitas', 'fasilitas'
    ];

    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }
}
