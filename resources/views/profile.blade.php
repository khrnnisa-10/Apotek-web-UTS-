@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8" style="background: linear-gradient(to bottom right, #e0f7fa, #ffffff);">
    <div class="container">
        <h1 class="text-center mb-5 text-teal-800 fw-bold">Dashboard Rumah Sakit Online 🏥</h1>

        <div class="row g-4 mb-4">
            <!-- Total Pasien -->
            <div class="col-md-3">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Total Pasien</h6>
                        <h3 class="text-success fw-bold">120</h3>
                        <p class="text-muted mb-0">Terdaftar bulan ini</p>
                    </div>
                </div>
            </div>

            <!-- Dokter Aktif -->
            <div class="col-md-3">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Dokter Aktif</h6>
                        <h3 class="text-primary fw-bold">18</h3>
                        <p class="text-muted mb-0">Siap melayani pasien</p>
                    </div>
                </div>
            </div>

            <!-- Ruang Rawat -->
            <div class="col-md-3">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Ruang Rawat</h6>
                        <h3 class="text-warning fw-bold">12</h3>
                        <p class="text-muted mb-0">Tersedia saat ini</p>
                    </div>
                </div>
            </div>

            <!-- Layanan Tersedia -->
            <div class="col-md-3">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Layanan Tersedia</h6>
                        <h3 class="text-danger fw-bold">8</h3>
                        <p class="text-muted mb-0">Spesialis dan konsultasi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Statistik Pasien -->
        <div class="card shadow-lg border-0 mb-4" style="border-radius: 15px;">
            <div class="card-body">
                <h5 class="text-teal-800 fw-bold mb-4">Statistik Pasien Bulanan</h5>
                <canvas id="chartPasien" height="100"></canvas>
            </div>
        </div>

        <!-- Tabel Pasien Terbaru -->
        <div class="card shadow-lg border-0" style="border-radius: 15px;">
            <div class="card-body">
                <h5 class="text-teal-800 fw-bold mb-4">Pasien Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Umur</th>
                                <th>Dokter</th>
                                <th>Ruang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Aisyah Rahma</td>
                                <td>25</td>
                                <td>Dr. Siti Rahma</td>
                                <td>Rawat Inap 1</td>
                                <td><span class="badge bg-success">Dirawat</span></td>
                            </tr>
                            <tr>
                                <td>Rizky Adi</td>
                                <td>40</td>
                                <td>Dr. Rizky Handoko</td>
                                <td>ICU 2</td>
                                <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                            </tr>
                            <tr>
                                <td>Laila Muthia</td>
                                <td>8</td>
                                <td>Dr. Laila Muthia</td>
                                <td>Rawat Anak 3</td>
                                <td><span class="badge bg-success">Dirawat</span></td>
                            </tr>
                            <tr>
                                <td>Fajar Nugroho</td>
                                <td>32</td>
                                <td>Dr. Fajar Nugroho</td>
                                <td>Rawat Gigi 1</td>
                                <td><span class="badge bg-success">Dirawat</span></td>
                            </tr>
                            <tr>
                                <td>Nabila Ayu</td>
                                <td>29</td>
                                <td>Dr. Nabila Ayu</td>
                                <td>Rawat Kandungan 2</td>
                                <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                            </tr>
                            <tr>
                                <td>Ahmad Syah</td>
                                <td>50</td>
                                <td>Dr. Andi Pratama</td>
                                <td>Konsultasi Psikologi 1</td>
                                <td><span class="badge bg-success">Dirawat</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartPasien').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
            datasets: [{
                label: 'Jumlah Pasien',
                data: [50, 70, 80, 65, 90, 100, 120],
                borderColor: '#00897b',
                backgroundColor: 'rgba(0, 151, 136, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection