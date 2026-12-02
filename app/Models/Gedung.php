<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gedung extends Model
{
    use HasFactory;

    protected $table = 'gedung';

    protected $fillable = ['nama_gedung', 'deskripsi', 'fasilitas'];

    protected $casts = [
        'fasilitas' => 'array',
    ];

    public function ruang()
    {
        return $this->hasMany(Ruang::class);
    }
}
