<script>
document.addEventListener("DOMContentLoaded", function () {
    if (!window.location.hash) {
        return;
    }

    const target = document.querySelector(window.location.hash);

    if (!target) {
        return;
    }

    const offset = 110;
    const top = target.getBoundingClientRect().top + window.scrollY - offset;

    window.scrollTo({
        top: top,
        behavior: 'smooth'
    });

    target.classList.add("search-highlight");

    setTimeout(() => {
        target.classList.remove("search-highlight");
    }, 2500);
});
</script>
<nav class="navbar">
     @if($setting && $setting->logo)
    <a href="{{ route('beranda') }}" class="logo-container" aria-label="Beranda">
        <img src="{{ asset('uploads/logo/' . $setting->logo) }}" alt="Logo" class="logo-img">
    </a>
@endif
    <div class="search-container">
        <form action="{{ route('search') }}" method="GET" class="search-form" role="search">
            <i class="fas fa-search search-icon" aria-hidden="true"></i>
            <input
                class="search-input"
                type="search"
                name="k"
                placeholder="Cari produk, layanan, kontak..."
                value="{{ request('k') }}"
                aria-label="Cari di website"
            >
        </form>

        @if(session('error'))
            <div class="search-error" role="alert">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <div class="menu-container">
        <a href="{{ route('beranda') }}" class="menu-item {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('about') }}" class="menu-item {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
        <a href="{{ route('pelayanan') }}" class="menu-item {{ request()->routeIs('pelayanan') ? 'active' : '' }}">Layanan</a>
        <a href="{{ route('kontak') }}" class="menu-item {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
    </div>
</nav>