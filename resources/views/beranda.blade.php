@extends('layouts.app')

@section('content')
<style>
.hero-section {
    position: relative;
    background:
        linear-gradient(135deg, rgba(209, 219, 218, 0.7), rgba(0, 200, 255, 0.7)),
        url("{{ asset('img/apotekweb.jpg') }}")
        center/cover no-repeat;
    color: white;
    text-align: center;
    padding: 180px 20px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.hero-section h1 {
    font-size: 3.5rem;
    font-weight: 800;
    color: #ffffff;
    text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.hero-section p {
    font-size: 1.25rem;
    margin-top: 15px;
    color: #f1f1f1;
}

.hero-buttons {
    margin-top: 30px;
}

.hero-buttons .btn {
    padding: 14px 40px;
    border-radius: 50px;
    font-weight: 600;
    margin: 10px;
    transition: 0.3s ease;
}

.btn-primary-custom {
    background-color: #0288d1;
    color: white;
    border: none;
    box-shadow: 0 4px 12px rgba(2, 136, 209, 0.5);
}

.btn-primary-custom:hover {
    background-color: #0277bd;
}

.btn-outline-light {
    border: 2px solid white;
    color: white;
}

.btn-outline-light:hover {
    background-color: white;
    color: #0277bd;
}

.btn-danger {
    background-color: #E53935;
    border: none;
    color: white;
}

.btn-danger:hover {
    background-color: #B71C1C;
}

/* ====== BAGIAN CABANG ====== */
.branch-section {
    background-color: #f8f9fa;
    padding: 80px 20px;
    text-align: center;
}

.branch-section h2 {
    color: #0288d1;
    font-weight: 700;
    margin-bottom: 40px;
}

.branch-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}

.branch-card {
    background-color: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 25px;
    width: 250px;
    transition: 0.3s ease;
}

.branch-card:hover {
    transform: translateY(-5px);
}

.branch-card h4 {
    color: #0288d1;
    margin-bottom: 10px;
}

/* ====== PETA ====== */
.map-section {
    background-color: #e1f5fe;
    padding: 60px 20px;
    text-align: center;
}

.map-section h2 {
    color: #0277bd;
    font-weight: 700;
    margin-bottom: 20px;
}

.map-container iframe {
    width: 100%;
    max-width: 900px;
    height: 400px;
    border: 0;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .branch-card {
        width: 90%;
    }
}
</style>

<!-- ====== HERO SECTION ====== -->
<section class="hero-section">
    <h1>Sistem Informasi Apotek</h1>
    <p>Kelola stok obat, penjualan, dan layanan pelanggan dengan mudah dan cepat</p>

    <div class="hero-buttons">
        @guest
            <a href="{{ route('login') }}" class="btn btn-primary-custom">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-outline-light">Daftar Sekarang</a>
        @else
            <a href="{{ url('/obat') }}" class="btn btn-primary-custom">Kelola Obat</a>
            <a href="{{ url('/transaksi') }}" class="btn btn-outline-light">Lihat Transaksi</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        @endguest
    </div>
</section>

<!-- ====== CABANG APOTEK ====== -->
<section class="branch-section">
    <h2>Cabang Apotek di Seluruh Indonesia</h2>
    <div class="branch-list">
        <div class="branch-card">
            <h4>Jakarta</h4>
            <p>Jl. Sudirman No. 25, Jakarta Pusat</p>
        </div>
        <div class="branch-card">
            <h4>Bandung</h4>
            <p>Jl. Asia Afrika No. 88, Bandung</p>
        </div>
        <div class="branch-card">
            <h4>Yogyakarta</h4>
            <p>Jl. Malioboro No. 10, Yogyakarta</p>
        </div>
        <div class="branch-card">
            <h4>Surabaya</h4>
            <p>Jl. Tunjungan No. 35, Surabaya</p>
        </div>
        <div class="branch-card">
            <h4>Medan</h4>
            <p>Jl. Gatot Subroto No. 12, Medan</p>
        </div>
    </div>
</section>

<!-- ====== PETA ====== -->
<section class="map-section">
    <h2>Lokasi Pusat Apotek Kami</h2>
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.8249134631344!2d106.82284487499166!3d-6.153705693827176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5e02e84fdfb%3A0x8eab3a7c72f32d18!2sApotek%20Jakarta%20Sehat!5e0!3m2!1sid!2sid!4v1698538829999!5m2!1sid!2sid" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</section>
@endsection
