<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $setting->judul_web ?? 'PRINTEX' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        @include('layouts.navbar')
    </nav>

    <!-- Tentang -->
    <section id="tentang">
    <div class="container">

        @if($tentang)

            <div class="text">

                @if($setting && $setting->logo)
                    <img src="{{ asset('uploads/logo/' . $setting->logo) }}"
                    alt="Logo P"
                    class="about-logo">
                @endif

                <h1>{{ $tentang->judul }}</h1>

                <br>

                <div class="text-limit">
                    {!! $tentang->isi !!}
                </div>

            </div>

            <div class="gambar">

                @if($tentang->gambar)

                    <img
                        src="{{ asset($tentang->gambar) }}"
                        alt="{{ $tentang->judul }}"
                    >

                @else

                    <img
                        src="{{ asset('img/orang.png') }}"
                        alt="Default"
                    >

                @endif

            </div>

        @else

            <div class="text">

                @if($setting && $setting->logo)
                    <img
                        src="{{ asset('uploads/logo/' . $setting->logo) }}"
                        alt="Logo"
                        class="logo-img"
                    >
                @endif

                <h1>Tentang Kami</h1>

                <p>
                    Data Tentang Kami belum tersedia.
                </p>

            </div>

        @endif

    </div>
</section>
@include('layouts.floating')

    <footer class="printex-footer">
        @include('layouts.footer')
    </footer>

</body>
</html>