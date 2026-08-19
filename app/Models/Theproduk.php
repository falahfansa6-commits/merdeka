<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theproduk extends Model
{
    protected $table = 'the_products';

    protected $fillable = [
        'judul',
        'isi',
        'urutan'
    ];
}
