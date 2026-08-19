<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tentang extends Model
{
    protected $table = 'abouts';

    protected $fillable = [
        'judul',
        'isi',
        'gambar'
    ];
}
