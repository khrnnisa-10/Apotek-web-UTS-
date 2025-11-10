@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="text-center mb-4">Artikel Kesehatan & Rumah Sakit</h1>
    <p class="text-center">Baca artikel terbaru seputar kesehatan, layanan rumah sakit, dan tips hidup sehat.</p>

    <!-- Artikel 1 -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h3 class="card-title">Pentingnya Pemeriksaan Rutin di Rumah Sakit</h3>
            <p class="card-text">
                Pemeriksaan kesehatan secara rutin sangat penting untuk mendeteksi penyakit sejak dini. 
                Rumah sakit menyediakan layanan pemeriksaan lengkap seperti cek darah, tekanan darah, dan konsultasi dokter spesialis.
            </p>
            <a href="#" class="btn btn-primary">Baca Selengkapnya</a>
        </div>
    </div>

    <!-- Artikel 2 -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h3 class="card-title">Tips Memilih Rumah Sakit Terpercaya</h3>
            <p class="card-text">
                Memilih rumah sakit yang tepat sangat penting untuk kualitas perawatan kesehatan. 
                Perhatikan fasilitas, reputasi dokter, layanan darurat, dan ulasan pasien sebelum memilih rumah sakit.
            </p>
            <a href="#" class="btn btn-primary">Baca Selengkapnya</a>
        </div>
    </div>

    <!-- Artikel 3 -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h3 class="card-title">Pelayanan IGD dan Pentingnya Cepat Tanggap</h3>
            <p class="card-text">
                Unit Gawat Darurat (UGD) rumah sakit berperan penting saat kondisi darurat. 
                Ketahui kapan harus langsung ke UGD dan layanan apa yang tersedia untuk penanganan cepat.
            </p>
            <a href="#" class="btn btn-primary">Baca Selengkapnya</a>
        </div>
    </div>

    <!-- Artikel 4 -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h3 class="card-title">Kiat Menjaga Kesehatan Saat Rawat Inap</h3>
            <p class="card-text">
                Saat menjalani rawat inap, menjaga pola makan, kebersihan, dan komunikasi dengan tim medis sangat penting. 
                Tips berikut membantu pasien lebih nyaman dan mempercepat proses pemulihan.
            </p>
            <a href="#" class="btn btn-primary">Baca Selengkapnya</a>
        </div>
    </div>
</div>
@endsection
