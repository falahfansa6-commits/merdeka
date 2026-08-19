@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Web Setting</title>
     <link rel="stylesheet" href="{{ asset('css/pel.css') }}">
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
            background: #f2f2f2;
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

            <div class="header-section">
                <h2>Dashboard Admin</h2>
            </div>

            <p style="margin-bottom: 25px; color: #475569; font-size: 14px;">
                Selamat datang di Dashboard Admin <b>Printex</b>. Silakan pilih menu yang ingin dikelola.
            </p>

    <h2>Web Setting</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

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
                            href="{{ route('web-setting.edit', $setting->id) }}"
                            class="btn-edit"
                        >
                            Edit
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        Belum ada data Web Setting.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</body>

</html>

@endsection