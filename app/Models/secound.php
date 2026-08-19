<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class secound extends Model
{
    protected $table = 'seconds';

    protected $fillable = [
        'judul',
        'isi',
        'gambar'
    ];
}
