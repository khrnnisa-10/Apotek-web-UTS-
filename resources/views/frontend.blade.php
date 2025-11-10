<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HospitalCare - Konsultasi Kesehatan Modern</title>

  <!-- Font & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    :root {
      --primary: #00bcd4;
      --secondary: #00838f;
      --accent: #26c6da;
      --light: #f8fcfc;
      --dark: #1e2a2f;
      --white: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Inter", sans-serif;
      background: var(--light);
      color: var(--dark);
      scroll-behavior: smooth;
      overflow-x: hidden;
    }

    /* === NAVBAR === */
    header {
      background: var(--white);
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    nav {
      max-width: 1200px;
      margin: auto;
      padding: 16px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-weight: 700;
      font-size: 1.6rem;
      color: var(--primary);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .nav-links {
      display: flex;
      list-style: none;
      gap: 25px;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 500;
      transition: 0.3s;
      position: relative;
    }

    .nav-links a:hover {
      color: var(--primary);
    }

    .nav-links a::after {
      content: "";
      position: absolute;
      bottom: -6px;
      left: 0;
      width: 0%;
      height: 2px;
      background: var(--primary);
      transition: width 0.3s;
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    /* === HERO === */
    .hero {
      background: linear-gradient(120deg, rgba(0, 188, 212, 0.85), rgba(0, 131, 143, 0.85)),
        url("{{ asset('storage/hero-hospitalcare.png') }}") center/cover no-repeat;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--white);
      padding: 0 20px;
    }

    .hero h1 {
      font-size: 3.8rem;
      line-height: 1.2;
      margin-bottom: 18px;
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .hero p {
      font-size: 1.25rem;
      max-width: 700px;
      margin-bottom: 40px;
      opacity: 0.95;
    }

    .hero .buttons {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn {
      background: var(--accent);
      color: var(--white);
      padding: 14px 36px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.3s;
      box-shadow: 0 6px 20px rgba(0, 188, 212, 0.4);
    }

    .btn:hover {
      background: var(--white);
      color: var(--secondary);
      transform: translateY(-3px);
    }

    .btn-outline {
      background: transparent;
      border: 2px solid var(--white);
    }

    .btn-outline:hover {
      background: var(--white);
      color: var(--secondary);
    }

    /* === SERVICES === */
    .services {
      background: var(--white);
      text-align: center;
      padding: 100px 20px;
    }

    .services h2 {
      color: var(--secondary);
      font-size: 2.2rem;
      margin-bottom: 20px;
    }

    .services p {
      color: #666;
      max-width: 700px;
      margin: auto;
      margin-bottom: 60px;
      line-height: 1.6;
    }

    .service-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 35px;
      max-width: 1100px;
      margin: auto;
    }

    .service-card {
      background: var(--white);
      padding: 40px 25px;
      border-radius: 20px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 35px rgba(0, 188, 212, 0.25);
    }

    .service-card i {
      font-size: 3rem;
      color: var(--primary);
      margin-bottom: 20px;
    }

    .service-card h3 {
      color: var(--secondary);
      margin-bottom: 10px;
      font-weight: 600;
    }

    .service-card p {
      font-size: 0.95rem;
      color: #555;
      line-height: 1.6;
    }

    /* === CTA === */
    .cta {
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      color: var(--white);
      text-align: center;
      padding: 100px 20px;
    }

    .cta h2 {
      font-size: 2.2rem;
      margin-bottom: 15px;
    }

    .cta p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      opacity: 0.9;
    }

    /* === FOOTER === */
    footer {
      background: var(--dark);
      color: var(--white);
      text-align: center;
      padding: 60px 20px;
    }

    footer .socials a {
      color: var(--white);
      margin: 0 12px;
      font-size: 1.3rem;
      transition: 0.3s;
    }

    footer .socials a:hover {
      color: var(--accent);
    }

    footer p {
      margin-top: 25px;
      font-size: 0.9rem;
      opacity: 0.8;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2.5rem;
      }

      .hero p {
        font-size: 1rem;
      }
    }
  </style>
</head>

<body>
  <!-- === NAVBAR === -->
  <header>
    <nav>
      <div class="logo"><i class="fa-solid fa-hospital"></i> HospitalCare</div>
      <ul class="nav-links">
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li><a href="{{ url('/layanan') }}">Layanan</a></li>
        <li><a href="{{ url('/dokter') }}">Dokter</a></li>
        <li><a href="{{ url('/artikel') }}">Artikel</a></li>
        <li><a href="{{ url('/kontak') }}">Kontak</a></li>
        @guest
          <li><a href="{{ route('login') }}">Login</a></li>
          @if (Route::has('register'))
            <li><a href="{{ route('register') }}">Register</a></li>
          @endif
        @else
          <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
          <li>
            <a href="{{ route('logout') }}"
              onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
              @csrf
            </form>
          </li>
        @endguest
      </ul>
    </nav>
  </header>

  <!-- === HERO === -->
  <section class="hero">
    <h1>Selamat Datang di <span style="color:#b2ebf2;">HospitalCare</span></h1>
    <p>Tempat terbaik untuk konsultasi kesehatan online dengan dokter profesional terpercaya 💙</p>
    <div class="buttons">
      <a href="{{ url('/konsultasi') }}" class="btn">Mulai Konsultasi</a>
      <a href="{{ url('/layanan') }}" class="btn btn-outline">Lihat Layanan</a>
    </div>
  </section>

  <!-- === SERVICES === -->
  <section class="services">
    <h2>Layanan Unggulan Kami</h2>
    <p>Kami hadir untuk memberikan pelayanan kesehatan terbaik dengan teknologi modern dan tenaga profesional.</p>
    <div class="service-grid">
      <div class="service-card">
        <i class="fas fa-heartbeat"></i>
        <h3>Klinik Jantung</h3>
        <p>Perawatan jantung terbaik dengan dokter spesialis dan peralatan modern.</p>
      </div>
      <div class="service-card">
        <i class="fas fa-user-md"></i>
        <h3>Poli Umum</h3>
        <p>Pemeriksaan kesehatan umum cepat dan nyaman dengan dokter berpengalaman.</p>
      </div>
      <div class="service-card">
        <i class="fas fa-x-ray"></i>
        <h3>Radiologi & Laboratorium</h3>
        <p>Hasil pemeriksaan akurat dan cepat untuk menunjang diagnosa medis Anda.</p>
      </div>
    </div>
  </section>

  <!-- === CTA === -->
  <section class="cta">
    <h2>Mulai Hidup Sehat Bersama Kami!</h2>
    <p>Daftarkan diri Anda untuk menikmati kemudahan konsultasi dan layanan medis secara online.</p>
    @guest
      <a href="{{ route('register') }}" class="btn">Daftar Sekarang</a>
    @else
      <a href="{{ url('/konsultasi') }}" class="btn">Mulai Konsultasi</a>
    @endguest
  </section>

  <!-- === FOOTER === -->
  <footer>
    <div class="socials">
      <a href="#"><i class="fab fa-facebook"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-linkedin"></i></a>
    </div>
    <p>&copy; {{ date('Y') }} HospitalCare | Dibuat dengan 💙 untuk Indonesia Sehat</p>
  </footer>
</body>
</html>
