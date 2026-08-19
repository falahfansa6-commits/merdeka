<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpatKontak extends Model
{
    protected $table = 'contact_links';

    protected $fillable = [
        'judul',
        'isi',
        'text_link',
        'link',
        'urutan'
    ];
}
