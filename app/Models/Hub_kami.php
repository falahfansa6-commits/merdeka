<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hub_kami extends Model
{
    protected $table = 'contact_messages';
    protected $fillable = [
        'nama',
        'no_wa',
        'email',
        'isi'
    ];
}
