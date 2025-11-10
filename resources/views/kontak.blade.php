@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">📞 Hubungi Kami</h1>
        <p class="text-muted">Hubungi apotek kami untuk pertanyaan, pemesanan obat, atau saran pelayanan.</p>
    </div>

    <div class="row g-4">
        <!-- Info Kontak -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h4 class="text-primary mb-3">Informasi Apotek</h4>
                <p><strong>Nama Apotek:</strong> Apotek Sehat Bersama</p>
                <p><strong>Alamat:</strong> Jl. Kesehatan No. 45, Jakarta</p>
                <p><strong>Telepon:</strong> (021) 555-7890</p>
                <p><strong>Email:</strong> info@apoteksehat.com</p>
                <p><strong>Jam Operasional:</strong> Senin - Sabtu, 08.00 - 21.00 WIB</p>
                <p><strong>Pelayanan Darurat:</strong> Hubungi (021) 999-4321 (24 Jam)</p>
            </div>
        </div>

        <!-- Form Kontak -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h4 class="text-primary mb-3">Kirim Pesan</h4>
                <form action="{{ url('/kirim-pesan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control rounded-pill" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="telepon" class="form-label">Telepon</label>
                        <input type="text" class="form-control rounded-pill" id="telepon" name="telepon" required>
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea class="form-control rounded-4" id="pesan" name="pesan" rows="5" required placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted">Apotek Sehat Bersama selalu siap membantu kebutuhan kesehatan Anda 💊</p>
    </div>
</div>
@endsection
