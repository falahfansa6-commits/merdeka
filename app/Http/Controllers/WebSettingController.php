<?php

namespace App\Http\Controllers;

use App\Models\WebSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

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

   
    public function create()
    {
        return view('web-setting.create');
    }

    // Store: Menyimpan data pengaturan web baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul_web' => 'required|string|max:255',
            'logo'      => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'no_wa'     => 'required|string',
            'instagram' => 'required|string',
        ]);

        $setting = new WebSetting();
        $setting->judul_web = $request->judul_web;
        $setting->no_wa = $request->no_wa;
        $setting->instagram = $request->instagram;

        // Handle upload logo
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $namaLogo = time() . '.' . $logo->getClientOriginalExtension();
            
            // Pastikan folder ada
            if (!file_exists(public_path('uploads/logo'))) {
                mkdir(public_path('uploads/logo'), 0777, true);
            }

            $logo->move(public_path('uploads/logo'), $namaLogo);
            $setting->logo = $namaLogo;
        }

        $setting->save();

        return redirect()->route('websetting.index')
            ->with('success', 'Pengaturan website berhasil ditambahkan.');
    }

    // Show: Menampilkan detail data tertentu (Opsional)
    public function show(WebSetting $webSetting)
    {
        return view('web-setting.show', compact('webSetting'));
    }

  public function edit()
{
  
    $setting = WebSetting::firstOrFail(); 

    return view('web-setting.edit', compact('setting'));
}

    // Update: Memperbarui data pengaturan web
    public function update(Request $request)
    {
        $request->validate([
            'judul_web' => 'required|string|max:255',
            'logo'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'no_wa'     => 'nullable|string',
            'instagram' => 'nullable|string',
        ]);

        $setting = WebSetting::firstOrFail();

        $setting->judul_web = $request->judul_web;
        $setting->no_wa = $request->no_wa;
        $setting->instagram = $request->instagram;

       
        if ($request->hasFile('logo')) {
            
            if ($setting->logo && file_exists(public_path('uploads/logo/' . $setting->logo))) {
                unlink(public_path('uploads/logo/' . $setting->logo));
            }

            $logo = $request->file('logo');
            $namaLogo = time() . '.' . $logo->getClientOriginalExtension();
            
            $logo->move(public_path('uploads/logo'), $namaLogo);
            $setting->logo = $namaLogo;
        }

        $setting->save();

        return redirect()->route('websetting.index')
            ->with('success', 'Pengaturan website berhasil diperbarui.');
    }

   
    public function destroy(WebSetting $webSetting)
    {
        
        if ($webSetting->logo && file_exists(public_path('uploads/logo/' . $webSetting->logo))) {
            unlink(public_path('uploads/logo/' . $webSetting->logo));
        }

        $webSetting->delete();

        return redirect()->route('websetting.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}