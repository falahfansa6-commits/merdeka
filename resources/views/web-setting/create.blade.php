@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/slider.css') }}">

<div class="main-wrapper">
    <div class="container" style="max-width: 600px;">
        
        <div class="card">
            
            <div class="header-section" style="border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                <h1>Tambah Pengaturan Website</h1>
            </div>

            @if($errors->any())
                <div class="alert-danger" style="background: #fee2e2; border: 1px solid #f87171; color: #b91c1c; padding: 12px; border-radius: 6px; margin-top: 15px;">
                    <p style="margin: 0; font-weight: bold;">
                        <i class="fa-solid fa-triangle-exclamation"></i> Harap perbaiki kesalahan pengisian form di bawah ini.
                    </p>
                </div>
            @endif

            <form action="{{ route('websetting.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group" style="margin-top: 15px;">
                    <label for="judul_web">Judul Website <span style="color: #ef4444;">*</span></label>
                    <input 
                        type="text" 
                        id="judul_web" 
                        name="judul_web" 
                        maxlength="255"
                        value="{{ old('judul_web') }}" 
                        placeholder="Masukkan judul website"
                        class="@error('judul_web') is-invalid @enderror"
                        required>
                    @error('judul_web')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="form-group" style="margin-top: 15px;">
                    <label for="logo">Logo Website <span style="color: #ef4444;">*</span></label>
                    <input 
                        type="file" 
                        id="logo" 
                        name="logo" 
                        accept="image/png, image/jpeg, image/jpg, image/webp"
                        class="@error('logo') is-invalid @enderror"
                        required>
                    <small style="color: #64748b; font-size: 11px; display: block; margin-top: 2px;">Format: PNG, JPG, JPEG, WEBP (Maks. 2MB)</small>
                    @error('logo')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="form-group" style="margin-top: 15px;">
                    <label for="no_wa">Link Nomor WhatsApp <span style="color: #ef4444;">*</span></label>
                    <input 
                        type="text" 
                        id="no_wa" 
                        name="no_wa" 
                        value="{{ old('no_wa') }}" 
                        placeholder="Contoh: 0812344556"
                        class="@error('no_wa') is-invalid @enderror"
                        required>
                    @error('no_wa')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="form-group" style="margin-top: 15px;">
                    <label for="instagram">Akun Instagram <span style="color: #ef4444;">*</span></label>
                    <input 
                        type="text" 
                        id="instagram" 
                        name="instagram" 
                        value="{{ old('instagram') }}" 
                        placeholder="Contoh: @namatoko"
                        class="@error('instagram') is-invalid @enderror"
                        required>
                    @error('instagram')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="aksi" style="display: flex; justify-content: flex-start; margin-top: 25px; gap: 10px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                    <button type="submit" class="btn btn-add" style="background: #10b981; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                    <a href="{{ route('websetting.index') }}" class="btn btn-edit" style="background: #64748b; color: white; text-decoration: none; padding: 8px 16px; border-radius: 4px; display: inline-block;">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
    @include('layouts.footer_table')
</div>

@endsection