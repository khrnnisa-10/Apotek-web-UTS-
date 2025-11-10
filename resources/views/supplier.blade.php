@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">🏬 Daftar Supplier</h1>
        <p class="text-muted">Temukan mitra pemasok terpercaya untuk kebutuhan apotek Anda.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Supplier 1 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <img src="https://cdn-icons-png.flaticon.com/512/1027/1027567.png" 
                     class="card-img-top p-4" alt="Supplier Obat Generik">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">PT. Farma Sehat Abadi</h5>
                    <p class="card-text text-muted">Obat Generik & Suplemen</p>
                    <p class="small text-secondary mb-2">
                        Menyediakan berbagai obat generik bersertifikat BPOM dengan harga kompetitif.
                    </p>
                    <p class="mb-1"><strong>Min Order:</strong> 50 box</p>
                    <p class="mb-3"><strong>Jam Operasional:</strong> 08.00 - 17.00 WIB</p>
                    <a href="{{ url('/hubungi-supplier') }}" class="btn btn-success w-100 rounded-pill">
                        Hubungi Supplier
                    </a>
                </div>
            </div>
        </div>

        <!-- Supplier 2 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <img src="https://cdn-icons-png.flaticon.com/512/3176/3176299.png" 
                     class="card-img-top p-4" alt="Supplier Alat Medis">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">CV. Medika Prima</h5>
                    <p class="card-text text-muted">Alat Kesehatan & Laboratorium</p>
                    <p class="small text-secondary mb-2">
                        Menyediakan peralatan medis, alat diagnostik, dan kebutuhan laboratorium lengkap.
                    </p>
                    <p class="mb-1"><strong>Min Order:</strong> 10 unit</p>
                    <p class="mb-3"><strong>Jam Operasional:</strong> 09.00 - 18.00 WIB</p>
                    <a href="{{ url('/hubungi-supplier') }}" class="btn btn-success w-100 rounded-pill">
                        Hubungi Supplier
                    </a>
                </div>
            </div>
        </div>

        <!-- Supplier 3 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <img src="https://cdn-icons-png.flaticon.com/512/2750/2750657.png" 
                     class="card-img-top p-4" alt="Supplier Vitamin">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">PT. NutriPlus Indonesia</h5>
                    <p class="card-text text-muted">Vitamin & Suplemen Herbal</p>
                    <p class="small text-secondary mb-2">
                        Suplai vitamin dan suplemen herbal alami dengan bahan berkualitas tinggi.
                    </p>
                    <p class="mb-1"><strong>Min Order:</strong> 30 botol</p>
                    <p class="mb-3"><strong>Jam Operasional:</strong> 08.00 - 16.00 WIB</p>
                    <a href="{{ url('/hubungi-supplier') }}" class="btn btn-success w-100 rounded-pill">
                        Hubungi Supplier
                    </a>
                </div>
            </div>
        </div>

        <!-- Supplier 4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <img src="https://cdn-icons-png.flaticon.com/512/3081/3081559.png" 
                     class="card-img-top p-4" alt="Supplier Alkes Rumah Sakit">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">PT. Sumber Medika Sentosa</h5>
                    <p class="card-text text-muted">Alat Kesehatan Rumah Sakit</p>
                    <p class="small text-secondary mb-2">
                        Fokus pada suplai alat kesehatan besar untuk rumah sakit dan klinik.
                    </p>
                    <p class="mb-1"><strong>Min Order:</strong> 5 unit</p>
                    <p class="mb-3"><strong>Jam Operasional:</strong> 08.30 - 17.30 WIB</p>
                    <a href="{{ url('/hubungi-supplier') }}" class="btn btn-success w-100 rounded-pill">
                        Hubungi Supplier
                    </a>
                </div>
            </div>
        </div>

        <!-- Supplier 5 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <img src="https://cdn-icons-png.flaticon.com/512/4322/4322123.png" 
                     class="card-img-top p-4" alt="Supplier Kosmetik Medis">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">CV. Beauty Derma Care</h5>
                    <p class="card-text text-muted">Kosmetik Medis & Perawatan Kulit</p>
                    <p class="small text-secondary mb-2">
                        Menyediakan produk dermatologi, skincare, dan kosmetik klinis aman.
                    </p>
                    <p class="mb-1"><strong>Min Order:</strong> 20 item</p>
                    <p class="mb-3"><strong>Jam Operasional:</strong> 09.00 - 17.00 WIB</p>
                    <a href="{{ url('/hubungi-supplier') }}" class="btn btn-success w-100 rounded-pill">
                        Hubungi Supplier
                    </a>
                </div>
            </div>
        </div>

        <!-- Supplier 6 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <img src="https://cdn-icons-png.flaticon.com/512/3346/3346709.png" 
                     class="card-img-top p-4" alt="Supplier Obat Herbal">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">PT. Herbal Nusantara</h5>
                    <p class="card-text text-muted">Obat Herbal Tradisional</p>
                    <p class="small text-secondary mb-2">
                        Menyediakan obat tradisional dan herbal alami dari bahan pilihan Indonesia.
                    </p>
                    <p class="mb-1"><strong>Min Order:</strong> 40 botol</p>
                    <p class="mb-3"><strong>Jam Operasional:</strong> 08.00 - 15.00 WIB</p>
                    <a href="{{ url('/hubungi-supplier') }}" class="btn btn-success w-100 rounded-pill">
                        Hubungi Supplier
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted">Butuh supplier lain? Kami siap menambah mitra baru sesuai kebutuhan apotek Anda 💚</p>
    </div>
</div>
@endsection
