<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    protected $table = 'pertandingans';

    protected $fillable = [
        'id_event',
        'gambar',
        'nama_event',
        'tanggal',
        'tempat',
        'penanggung_jawab',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
