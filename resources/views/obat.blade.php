@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">💊 Data Obat</h1>
        <p class="text-muted">Daftar obat-obatan yang tersedia di apotek kami untuk menunjang kesehatan Anda.</p>
    </div>

    <div class="row g-4">
        <!-- Obat 1 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <i class="fas fa-capsules fa-3x text-success mb-3"></i>
                    <h5 class="card-title text-primary">Paracetamol</h5>
                    <p class="text-muted small">
                        Obat penurun demam dan pereda nyeri ringan seperti sakit kepala dan nyeri otot.
                    </p>
                    <p class="fw-bold text-success">Rp 5.000</p>
                    <a href="#" class="btn btn-outline-success rounded-pill mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Obat 2 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <i class="fas fa-tablets fa-3x text-primary mb-3"></i>
                    <h5 class="card-title text-primary">Amoxicillin</h5>
                    <p class="text-muted small">
                        Antibiotik untuk mengobati infeksi bakteri pada saluran pernapasan, telinga, atau kulit.
                    </p>
                    <p class="fw-bold text-success">Rp 10.000</p>
                    <a href="#" class="btn btn-outline-success rounded-pill mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Obat 3 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <i class="fas fa-prescription-bottle-alt fa-3x text-warning mb-3"></i>
                    <h5 class="card-title text-primary">Vitamin C</h5>
                    <p class="text-muted small">
                        Suplemen vitamin untuk meningkatkan daya tahan tubuh dan mencegah sariawan.
                    </p>
                    <p class="fw-bold text-success">Rp 7.000</p>
                    <a href="#" class="btn btn-outline-success rounded-pill mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Obat 4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <i class="fas fa-syringe fa-3x text-danger mb-3"></i>
                    <h5 class="card-title text-primary">Insulin</h5>
                    <p class="text-muted small">
                        Obat penting untuk pengendalian kadar gula darah pada pasien diabetes melitus.
                    </p>
                    <p class="fw-bold text-success">Rp 85.000</p>
                    <a href="#" class="btn btn-outline-success rounded-pill mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Obat 5 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <i class="fas fa-pills fa-3x text-secondary mb-3"></i>
                    <h5 class="card-title text-primary">Ibuprofen</h5>
                    <p class="text-muted small">
                        Pereda nyeri dan peradangan untuk sakit gigi, nyeri haid, dan nyeri otot.
                    </p>
                    <p class="fw-bold text-success">Rp 8.000</p>
                    <a href="#" class="btn btn-outline-success rounded-pill mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Obat 6 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <i class="fas fa-vial fa-3x text-info mb-3"></i>
                    <h5 class="card-title text-primary">Sirup Batuk</h5>
                    <p class="text-muted small">
                        Meredakan batuk kering maupun berdahak, aman untuk anak-anak dan dewasa.
                    </p>
                    <p class="fw-bold text-success">Rp 12.000</p>
                    <a href="#" class="btn btn-outline-success rounded-pill mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted">Semua obat telah terdaftar resmi di BPOM dan tersedia di Apotek Sehat Bersama 🌿</p>
    </div>
</div>
@endsection
