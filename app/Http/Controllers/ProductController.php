<?php

namespace App\Http\Controllers;

use App\Models\Product;  
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Menampilkan semua data product
     */
    public function index()
    {
        $products = Product::orderBy('urutan', 'asc')->get();

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan halaman tambah product
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Menyimpan product baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'urutan' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'judul',
            'isi',
            'urutan',
        ]);

        // Upload gambar
        if ($request->hasFile('gambar')) {

            $folder = public_path('uploads/produk');

            // Buat folder jika belum ada
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $gambar = $request->file('gambar');

            // Nama file unik
            $namaGambar = time() . '_' .
                Str::random(10) . '.' .
                $gambar->getClientOriginalExtension();

            // Simpan gambar
            $gambar->move($folder, $namaGambar);

            // Simpan nama file ke database
            $data['gambar'] = $namaGambar;
        }

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit product
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Mengupdate product
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'urutan' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'judul',
            'isi',
            'urutan',
        ]);

       
        if ($request->hasFile('gambar')) {

           
            if ($product->gambar) {

                $gambarLama = public_path(
                    'uploads/produk/' . $product->gambar
                );

                if (File::exists($gambarLama)) {
                    File::delete($gambarLama);
                }
            }

            $folder = public_path('uploads/produk');

            // Buat folder jika belum ada
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $gambar = $request->file('gambar');

            // Nama file unik
            $namaGambar = time() . '_' .
                Str::random(10) . '.' .
                $gambar->getClientOriginalExtension();

            // Simpan gambar baru
            $gambar->move($folder, $namaGambar);

            // Update nama gambar di database
            $data['gambar'] = $namaGambar;
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Data berhasil diubah.');
    }

    /**
     * Menghapus product
     */
    public function destroy(Product $product)
    {
        // Hapus file gambar
        if ($product->gambar) {

            $fileGambar = public_path(
                'uploads/produk/' . $product->gambar
            );

            if (File::exists($fileGambar)) {
                File::delete($fileGambar);
            }
        }

        // Hapus data dari database
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}