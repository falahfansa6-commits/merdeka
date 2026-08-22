@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Web Setting</title>
    <link rel="stylesheet" href="{{ asset('css/slider.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .btn-tambah {
            display: inline-block;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
             background:#ec0000;
            color:#fff;
        }

        .logo {
            width: 120px;
            height: 70px;
            object-fit: contain;
        }

        .btn-edit {
            display: inline-block;
            padding: 7px 12px;
            background: #ffc107;
            color: #000;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
    <div class="container">
        <div class="card">


    <h2>WEB SETTING</h2>

    <a href="{{ route('websetting.edit') }}" class="btn btn-add" style="display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-plus"></i> Tambah Data
                </a>

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif
<br><br>
    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Judul Web</th>
                <th>Logo</th>
                <th>Nomor WhatsApp</th>
                <th>Instagram</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($settings as $setting)

                <tr>
                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $setting->judul_web }}
                    </td>

                    <td>
                        @if($setting->logo)
                            <img
                                src="{{ asset('uploads/logo/' . $setting->logo) }}"
                                alt="Logo"
                                class="logo">
                        @else
                            Tidak ada logo
                        @endif
                    </td>

                    <td>
                        {{ $setting->no_wa ?? '-' }}
                    </td>

                    <td>
                        {{ $setting->instagram ?? '-' }}
                    </td>

                    <td>
                        <a
                            href="{{ route('websetting.edit') }}"
                            class="btn-edit">
                            Edit
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        Belum ada data Web Setting.
                        <a href="{{ route('web-setting.edit') }}" class="btn-edit">
                            Tambah Web Setting
                        </a>
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</body>

</html>

@endsection