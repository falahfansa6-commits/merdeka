@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="{{ asset('css/websetting.css') }}">

<div class="websetting-page">

    <div class="websetting-card">

        <h2>Web Setting</h2>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('websetting.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="websetting-form">

            @csrf

            <div class="form-group">
                <label>Judul Web</label>

                <input
                    type="text"
                    name="judul_web"
                    value="{{ old('judul_web', $setting->judul_web ?? '') }}"
                    placeholder="Masukkan judul web">
            </div>

            <div class="form-group">
                <label>Logo</label>

                <input
                    type="file"
                    name="logo"
                    accept="image/*">

                @if(!empty($setting?->logo))
                    <img
                        src="{{ asset('uploads/logo/' . $setting->logo) }}"
                        class="logo-preview"
                        alt="Logo">
                @endif
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp</label>

                <input
                    type="text"
                    name="no_wa"
                    value="{{ old('no_wa', $setting->no_wa ?? '') }}"
                    placeholder="08123456789">
            </div>

            <div class="form-group">
                <label>Instagram</label>

                <input
                    type="text"
                    name="instagram"
                    value="{{ old('instagram', $setting->instagram ?? '') }}"
                    placeholder="printex.official">
            </div>

            <div class="form-actions">

                <button type="submit" class="btn-simpan">
                    <i class="fa-solid fa-floppy-disk"></i>
                    &nbsp; Simpan Pengaturan
                </button>

                <a href="{{ route('websetting.index') }}"
                   class="btn-kembali">
                    <i class="fa-solid fa-arrow-left"></i>
                    &nbsp; Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection