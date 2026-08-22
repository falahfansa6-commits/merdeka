<?php

namespace App\Http\Controllers;

use App\Models\WebSetting;
use Illuminate\Http\Request;

class WebSettingController extends Controller
{
    public function dashboard()
{
    return view('admin.websetting');
}

public function index()
{
    $settings = WebSetting::all();

    return view('web-setting.index', compact('settings'));
}

    public function update(Request $request)
    {
        $request->validate([
            'judul_web' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'no_wa' => 'nullable|string|max:20',
            'instagram' => 'nullable|string|max:255',
        ]);

        $setting = WebSetting::first();

        if (!$setting) {
            $setting = new WebSetting();
        }

        $setting->judul_web = $request->judul_web;
        $setting->no_wa = $request->no_wa;
        $setting->instagram = $request->instagram;

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $namaLogo = time() . '.' . $logo->getClientOriginalExtension();

            $logo->move(
                public_path('uploads/logo'),
                $namaLogo
            );

            $setting->logo = $namaLogo;
        }

        $setting->save();

        return redirect()
            ->route('admin.websetting')
            ->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    public function edit()
    {
        $setting = WebSetting::first();

        return view('web-setting.edit', compact('setting'));
    }
}