@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!-- Memanggil file CSS dan Icon FontAwesome agar gaya visual form seragam -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/slider.css') }}">

<div class="main-wrapper">
    <div class="container" style="max-width: 600px;">
        
        <div class="card">
            
            <div class="header-section" style="border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                <h1>Edit Gambar Our Value</h1>
            </div>

            <!-- Menampilkan Error Validasi -->
            @if($errors->any())
                <div class="alert-danger" style="margin-top: 15px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Utama (Membungkus preview dan input agar fungsional) -->
            <form action="{{ route('ourvalueimage.update', $ourvalueimage->id) }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
                @csrf
                @method('PUT')

                <!-- Preview Gambar Saat Ini -->
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Gambar Saat Ini</label>
                    <div class="img-thumbnail-wrapper" style="width: 120px; height: 120px; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8fafc;">
                        <img src="{{ asset($ourvalueimage->gambar) }}" alt="Preview Gambar" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>

                <!-- Input File Baru -->
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="gambar" style="display: block; margin-bottom: 8px; font-weight: 600;">Pilih Gambar Baru</label>
                    <input 
                        type="file" 
                        id="gambar"
                        name="gambar"
                        style="display: block; width: 100%;">
                    <small class="text-muted-row" style="margin-top: 6px; display: block; color: #64748b;">*Biarkan kosong jika tidak ingin mengubah gambar. <br>
                    Format yang didukung: JPG, JPEG, PNG, atau WEBP. MAX 2MB.</small>
                </div>

                <!-- Tombol Aksi -->
                <div class="aksi" style="display: flex; justify-content: flex-start; margin-top: 25px; gap: 10px;">
                    <button type="submit" class="btn btn-add" style="background: #10b981; color: white; padding: 10px 16px; border: none; border-radius: 6px; cursor: pointer;">
                        <i class="fa-solid fa-floppy-disk"></i> Update Data
                    </button>
                    <a href="{{ route('ourvalueimage.index') }}" class="btn btn-edit" style="background: #64748b; color: white; padding: 10px 16px; text-decoration: none; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@include('layouts.footer_table')

@endsection