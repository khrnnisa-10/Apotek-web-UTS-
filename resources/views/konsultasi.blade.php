@extends('layouts.app')

@section('content')
<!-- HERO SECTION -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
    <div class="container">
        <h1 class="fw-bold text-primary mb-3" style="font-size: 2.8rem;">
            🩺 Konsultasi Kesehatan 
        </h1>
        <p class="text-secondary fs-5">
            Layanan konsultasi dengan dokter profesional kami untuk menjaga kesehatan Anda dan keluarga.
        </p>
        <a href="#form-konsultasi" class="btn btn-primary btn-lg shadow mt-3 px-4 py-2">
            Mulai Konsultasi Sekarang
        </a>
    </div>
</section>

<!-- DOKTER SECTION -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center text-success mb-4 fw-semibold">👩‍⚕️ Tim Dokter Profesional</h2>
        <p class="text-center text-muted mb-5">
            Pilih dokter berpengalaman sesuai kebutuhan Anda.
        </p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-lg border-0 rounded-4 h-100">
                    <img src="https://via.placeholder.com/400x250?text=Dr.+Andi" class="card-img-top rounded-top-4" alt="Dr Andi">
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1 text-primary">dr. Andi Pratama, Sp.PD</h5>
                        <p class="text-muted mb-2">Spesialis Penyakit Dalam</p>
                        <span class="badge bg-info text-dark">10+ Tahun Pengalaman</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-lg border-0 rounded-4 h-100">
                    <img src="https://via.placeholder.com/400x250?text=Dr.+Rina" class="card-img-top rounded-top-4" alt="Dr Rina">
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1 text-primary">dr. Rina Kusuma, Sp.A</h5>
                        <p class="text-muted mb-2">Spesialis Anak</p>
                        <span class="badge bg-info text-dark">8+ Tahun Pengalaman</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-lg border-0 rounded-4 h-100">
                    <img src="https://via.placeholder.com/400x250?text=Dr.+Budi" class="card-img-top rounded-top-4" alt="Dr Budi">
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1 text-primary">dr. Budi Santoso, Sp.JP</h5>
                        <p class="text-muted mb-2">Spesialis Jantung</p>
                        <span class="badge bg-info text-dark">12+ Tahun Pengalaman</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FORM KONSULTASI -->
<section id="form-konsultasi" class="py-5" style="background-color: #f1f8e9;">
    <div class="container">
        <h2 class="text-center text-success mb-4 fw-semibold">📝 Formulir Konsultasi</h2>
        <p class="text-center text-muted mb-5">
            Silakan isi data di bawah ini untuk memulai konsultasi Anda.
        </p>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama" id="nama" class="form-control form-control-lg" placeholder="Masukkan nama Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" id="email" class="form-control form-control-lg" placeholder="Masukkan email aktif Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="dokter" class="form-label fw-semibold">Pilih Dokter</label>
                                <select name="dokter" id="dokter" class="form-select form-select-lg" required>
                                    <option value="" disabled selected>-- Pilih Dokter --</option>
                                    <option value="dr_andi">dr. Andi Pratama, Sp.PD</option>
                                    <option value="dr_rina">dr. Rina Kusuma, Sp.A</option>
                                    <option value="dr_budi">dr. Budi Santoso, Sp.JP</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="keluhan" class="form-label fw-semibold">Keluhan Anda</label>
                                <textarea name="keluhan" id="keluhan" rows="4" class="form-control form-control-lg" placeholder="Tuliskan keluhan atau gejala Anda..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-3 fw-semibold">
                                💬 Kirim Konsultasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
