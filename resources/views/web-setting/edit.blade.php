@extends('layouts.admin')

@section('content')

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Web Setting</title>
</head>

<body>

    <h2>Web Setting</h2>

    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.web-setting.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div>
            <label>Judul Web</label>
            <input
                type="text"
                name="judul_web"
                value="{{ old('judul_web', $setting->judul_web ?? '') }}"
            >
        </div>

        <br>

        <div>
            <label>Logo</label>
            <input
                type="file"
                name="logo"
                accept="image/*"
            >
        </div>

        @if(!empty($setting?->logo))
            <br>

            <img
                src="{{ asset('uploads/logo/' . $setting->logo) }}"
                width="120">
        @endif

        <br><br>

        <div>
            <label>Nomor WhatsApp</label>
            <input
                type="text"
                name="no_wa"
                value="{{ old('no_wa', $setting->no_wa ?? '') }}"
                placeholder="08123456789"
            >
        </div>

        <br>

        <div>
            <label>Instagram</label>
            <input
                type="text"
                name="instagram"
                value="{{ old('instagram', $setting->instagram ?? '') }}"
                placeholder="printex.official">
        </div>


        <br>

        <button type="submit">
            Simpan Pengaturan
        </button>

    </form>

</body>

</html>
@endsection