@extends('layouts.admin')

@section('title', 'Web Setting')

@section('content')

<!-- Menggunakan stylesheet slider.css dan ikon FontAwesome untuk keseragaman visual -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/slider.css') }}">

<div class="main-wrapper">
    <div class="container">

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="alert-success" style="padding: 12px 15px; background: #d1e7dd; color: #0f5132; border-radius: 5px; margin-bottom: 20px;">
                <p style="margin: 0; font-weight: bold;">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </p>
            </div>
        @endif

        <div class="card">

            <!-- Bagian Header Tabel & Tombol Tambah -->
            <div class="header-section" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
                <div>
                    <h2 style="margin: 0;">WEB SETTING</h2>
                    <p style="margin: 5px 0 0 0; color: #64748b; font-size: 14px;">Mengelola pengaturan judul, logo, dan tautan media sosial website.</p>
                </div>
                 <!-- Tombol Tambah Data -->
                {{-- <a href="{{ route('websetting.create') }}" class="btn btn-add" style="display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-plus"></i> Tambah Data
                </a> --}}
            </div>

            <!-- Tabel Data Responsif -->
            <div class="table-responsive">
                <table class="admin-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th width="60" style="padding: 12px; text-align: left;">No</th>
                            <th style="padding: 12px; text-align: left;">Judul Web</th>
                            <th style="padding: 12px; text-align: left;">Logo</th>
                            <th style="padding: 12px; text-align: left;">Nomor WhatsApp</th>
                            <th style="padding: 12px; text-align: left;">Instagram</th>
                            <th width="180" style="padding: 12px; text-align: left;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($settings as $setting)
                        <tr>
                            <!-- Kolom No -->
                            <td style="padding: 12px; font-weight: 600;">{{ $loop->iteration }}</td>

                            <!-- Kolom Judul Web -->
                            <td style="padding: 12px; font-weight: 600; color: #1e293b;">{{ $setting->judul_web }}</td>

                            <!-- Kolom Logo -->
                            <td style="padding: 12px;">
                                @if($setting->logo)
                                    <img src="{{ asset('uploads/logo/' . $setting->logo) }}" alt="Logo" style="width: 100px; height: 50px; object-fit: contain; background: #f8fafc; padding: 4px; border: 1px solid #e2e8f0; border-radius: 4px;">
                                @else
                                    <span style="color: #94a3b8; font-style: italic;">Tidak ada logo</span>
                                @endif
                            </td>

                            <!-- Kolom WhatsApp (Diubah menjadi Link Aktif) -->
                            <td style="padding: 12px;">
                                @if($setting->no_wa)
                                    <a href="https://wa.me/+62{{ $setting->no_wa }}" target="_blank" style="color: #10b981; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-brands fa-whatsapp"></i> {{ $setting->no_wa }}
                                    </a>
                                @else
                                    <span style="color: #64748b;">-</span>
                                @endif
                            </td>

                            <!-- Kolom Instagram (Diubah menjadi Link Aktif) -->
                            <td style="padding: 12px;">
                                @if($setting->instagram)
                                    <a href="https://instagram.com/{{ $setting->instagram }}" target="_blank" style="color: #e1306c; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-brands fa-instagram"></i> {{ $setting->instagram }}
                                    </a>
                                @else
                                    <span style="color: #64748b;">-</span>
                                @endif
                            </td>

                            <!-- Kolom Aksi -->
                            <td style="padding: 12px;">
                                <div class="aksi" style="display: flex; gap: 8px; justify-content: flex-start;">
                                    <a href="{{ route('websetting.edit', $setting->id) }}" class="btn btn-edit">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>

                                    {{-- <form action="{{ route('websetting.destroy', $setting->id) }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <i class="fa-solid fa-trash-can"></i> Hapus
                                        </button>
                                    </form> --}}
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #64748b; padding: 30px 20px;">
                                <i class="fa-solid fa-gears" style="font-size: 24px; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                                Belum ada data Web Setting saat ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <br>
            <!-- Tombol Kembali ke Dashboard Admin Web Setting -->
            <a href="{{ route('admin.websetting') }}" class="btn btn-back" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #64748b; color: #fff; text-decoration: none; border-radius: 5px;">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

@include('layouts.footer_table')

@endsection