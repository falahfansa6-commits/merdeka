<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebSetting extends Model
{
    protected $fillable = [
        'judul_web',
        'logo',
        'no_wa',
        'instagram',
    ];
}
