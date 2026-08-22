<?php

namespace App\Http\Controllers;

use App\Models\Hub_kami;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HubKamiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $hub_kami = Hub_kami::orderBy('id', 'desc')->get();

    return view('hub.index', compact('hub_kami'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kontak');
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    // Validasi form
    $request->validate([
        'nama' => 'required|min:3',
        'no_wa' => 'required|digits_between:10,13',
        'isi' => 'required',
        'email' => [
            'required',
            'email',
            'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/'
        ],
        'cf-turnstile-response' => 'required',
    ], [
        'nama.required' => 'Nama wajib diisi.',
        'nama.min' => 'Nama minimal 3 karakter.',

        'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
        'no_wa.digits_between' => 'Nomor WhatsApp harus 10-13 digit.',

        'isi.required' => 'Isi pesan wajib diisi.',

        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.regex' => 'Email harus menggunakan @gmail.com.',

        'cf-turnstile-response.required' =>
            'Silakan selesaikan verifikasi CAPTCHA terlebih dahulu.',
    ]);


    // ==============================
    // VERIFIKASI CLOUDFLARE TURNSTILE
    // ==============================

    $turnstileResponse = Http::asForm()->post(
        'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        [
            'secret' => env('TURNSTILE_SECRET_KEY'),
            'response' => $request->input('cf-turnstile-response'),
            'remoteip' => $request->ip(),
        ]
    );


    // Jika gagal menghubungi Cloudflare
    if (!$turnstileResponse->successful()) {
        return back()
            ->withInput()
            ->with('error', 'Gagal menghubungi Cloudflare. Silakan coba lagi.');
    }


    // Ambil hasil verifikasi
    $result = $turnstileResponse->json();


    // Jika CAPTCHA tidak valid
    if (!isset($result['success']) || $result['success'] !== true) {

        return back()
            ->withInput()
            ->with('error', 'Verifikasi CAPTCHA gagal. Silakan coba lagi.');
    }


    // ==============================
    // CAPTCHA BERHASIL
    // ==============================

    Hub_kami::create([
        'nama' => $request->nama,
        'no_wa' => $request->no_wa,
        'isi' => $request->isi,
        'email' => $request->email,
    ]);


    return redirect()
        ->route('kontak')
        ->with('success', 'Berhasil Mengirim Pesan');
}

    /**
     * Display the specified resource.
     */
    public function show(Hub_kami $hub_kami)
    {
        return view('hub.show', compact('hub_kami'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hub_kami $hub_kami)
    {
        return view('hub.edit', compact('hub_kami'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hub_kami $hub_kami)
    {
        $request->validate([
            'nama'  => 'required|min:3',
            'no_wa' => 'required|digits_between:10,13',
            'isi'   => 'required',
            'email' => [
                'required',
                'email',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/'
            ],
        ], [
            'email.regex' => 'Email harus menggunakan @gmail.com',
        ]);

        $hub_kami->update([
            'nama'  => $request->nama,
            'no_wa' => $request->no_wa,
            'isi'   => $request->isi,
            'email' => $request->email,
        ]);

        return redirect()->route('hub_kami.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hub_kami $hub_kami)
    {
        $hub_kami->delete();

        return redirect()->route('hub_kami.index')
            ->with('success', 'Data berhasil dihapus');
    }
}