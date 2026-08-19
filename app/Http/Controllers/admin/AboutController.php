<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\WebSetting;
use App\Models\Tentang;

class AboutController extends Controller
{
    public function index()
    {
        $setting = WebSetting::first();
        $tentang = Tentang::latest()->first();

        return view('admin.about', compact('setting', 'tentang'));
    }
}