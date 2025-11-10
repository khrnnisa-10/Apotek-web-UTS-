<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ApotekSehat - Apotek Modern & Layanan Kesehatan Digital</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --primary: #1cb5e0;
      --accent: #00e3ae;
      --light: #e7fcff;
      --dark: #0f172a;
      --muted: #64748b;
      --bg-gradient: linear-gradient(135deg, #e7fcff 0%, #f9ffff 40%, #d8fff4 100%);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg-gradient);
      color: var(--dark);
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
      padding: 10px;
      border: 8px solid rgba(0, 191, 166, 0.2);
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0, 191, 166, 0.25);
    }

    /* ======== LATAR BUNGA ======== */
    .flower {
      position: absolute;
      width: 40px;
      height: 40px;
      background: radial-gradient(circle, rgba(255,192,203,0.7) 20%, transparent 70%);
      border-radius: 50%;
      filter: blur(1px);
      animation: spin 18s linear infinite, float 12s ease-in-out infinite;
      opacity: 0.6;
    }

    .flower::before, .flower::after {
      content: "";
      position: absolute;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(255,182,193,0.7) 20%, transparent 70%);
      border-radius: 50%;
    }

    .flower::before { transform: rotate(45deg); }
    .flower::after { transform: rotate(90deg); }

    .flower:nth-child(1) { top: 10%; left: 15%; animation-delay: 0s; }
    .flower:nth-child(2) { top: 30%; left: 70%; animation-delay: 3s; }
    .flower:nth-child(3) { top: 60%; left: 40%; animation-delay: 6s; }
    .flower:nth-child(4) { top: 50%; left: 10%; animation-delay: 9s; }
    .flower:nth-child(5) { top: 80%; left: 80%; animation-delay: 5s; }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-40px); }
    }

    header {
      position: sticky; top: 0; z-index: 99;
      backdrop-filter: blur(12px);
      background: rgba(255, 255, 255, 0.7);
      box-shadow: 0 4px 16px rgba(0,0,0,0.05);
      border-radius: 16px;
      margin-bottom: 10px;
    }

    .navbar {
      max-width: 1200px;
      margin: auto;
      padding: 16px 20px;
      display: flex; justify-content: space-between; align-items: center;
    }

    .brand { display: flex; align-items: center; gap: 10px; }
    .logo {
      width: 48px; height: 48px;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: #fff; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: 18px;
      box-shadow: 0 3px 10px rgba(28, 181, 224, 0.4);
    }

    .nav-links { display: flex; gap: 20px; list-style: none; }
    .nav-links a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 500;
      transition: color .3s ease;
    }
    .nav-links a:hover { color: var(--primary); }

    .btn {
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 6px 16px rgba(28, 181, 224, 0.4); }
    .btn-outline { border: 2px solid var(--primary); color: var(--primary); background: transparent; }
    .btn:hover { transform: translateY(-2px); }

    .hero {
      position: relative;
      z-index: 1;
      padding: 100px 20px;
      text-align: left;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1fr 500px;
      align-items: center;
      max-width: 1200px;
      margin: auto;
      gap: 40px;
    }

    .hero h2 {
      font-size: 40px;
      font-weight: 700;
      color: var(--primary);
      animation: fadeInUp 1s ease both;
    }

    .hero p {
      color: var(--muted);
      margin: 16px 0 26px;
      animation: fadeInUp 1.4s ease both;
    }

    .actions { display: flex; gap: 14px; animation: fadeInUp 1.8s ease both; }

    .stats {
      display: flex;
      gap: 20px;
      margin-top: 40px;
      animation: fadeInUp 2s ease both;
    }

    .stat {
      flex: 1;
      background: rgba(255,255,255,0.7);
      border-radius: 16px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 25px rgba(28,181,224,0.15);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .stat:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 35px rgba(28,181,224,0.25);
    }

    .stat i { font-size: 28px; color: var(--primary); margin-bottom: 8px; }
    .stat h3 { font-size: 26px; color: var(--dark); margin: 6px 0; }
    .stat p { color: var(--muted); font-size: 14px; }

    .photo {
      width: 480px;
      height: 480px;
      border-radius: 50%;
      overflow: hidden;
      border: 10px solid rgba(28,181,224,0.5);
      box-shadow: 0 0 70px rgba(28,181,224,0.35);
      animation: glow 4s infinite ease-in-out;
      margin: auto;
      transition: transform .4s ease;
    }
    .photo:hover { transform: scale(1.05); }
    .photo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    @keyframes glow {
      0%,100% { box-shadow: 0 0 40px rgba(28,181,224,0.3); }
      50% { box-shadow: 0 0 70px rgba(0,227,174,0.5); }
    }

    footer {
      background: #04293A;
      color: #D1E8E2;
      text-align: center;
      padding: 40px 10px;
      margin-top: 80px;
      position: relative;
      z-index: 2;
      border-radius: 0 0 16px 16px;
    }

    .social a {
      color: #BEE9E0;
      margin: 0 8px;
      font-size: 18px;
      transition: color .3s;
    }

    .social a:hover { color: var(--accent); }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media(max-width: 900px) {
      .hero-grid { grid-template-columns: 1fr; text-align: center; }
      .photo { width: 300px; height: 300px; margin: auto; }
      .stats { flex-direction: column; }
    }
  </style>
</head>

<body>
  <!-- ======== LATAR BUNGA ======== -->
  <div class="flower"></div>
  <div class="flower"></div>
  <div class="flower"></div>
  <div class="flower"></div>
  <div class="flower"></div>

  <header>
    <nav class="navbar">
      <div class="brand">
        <div class="logo">AS</div>
        <h1>ApotekSehat</h1>
      </div>
      <ul class="nav-links">
        <li><a href="{{ url('/') }}">Beranda</a></li>
        <li><a href="{{ url('/obat') }}">Produk Obat</a></li>
        <li><a href="{{ url('/layanan') }}">Layanan</a></li>
        <li><a href="{{ url('/artikel') }}">Artikel Kesehatan</a></li>
        <li><a href="{{ url('/kontak') }}">Kontak</a></li>
      </ul>
      <div>
        <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
      </div>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-grid">
      <div>
        <h2>Apotek Online dengan Pelayanan Cepat & Aman 💊</h2>
        <p>Dapatkan kebutuhan obat dan suplemen kesehatanmu secara mudah, terpercaya, dan dikirim langsung ke rumahmu.</p>
        <div class="actions">
          <a href="{{ url('/obat') }}" class="btn btn-primary">Belanja Sekarang</a>
          <a href="{{ url('/layanan') }}" class="btn btn-outline">Lihat Layanan</a>
        </div>

        <div class="stats">
          <div class="stat">
            <i class="fas fa-capsules"></i>
            <h3>5000+</h3>
            <p>Produk Tersedia</p>
          </div>
          <div class="stat">
            <i class="fas fa-truck-medical"></i>
            <h3>100+</h3>
            <p>Pengiriman Harian</p>
          </div>
          <div class="stat">
            <i class="fas fa-star"></i>
            <h3>4.9★</h3>
            <p>Ulasan Pelanggan</p>
          </div>
        </div>
      </div>

      <div class="photo">
        <img src="{{ asset('img/fotonisa.jpg') }}" alt="Foto Profesional Nisa">
      </div>
    </div>
  </section>

  <footer>
    <h3>ApotekSehat</h3>
    <p>Apotek modern dengan layanan cepat, aman, dan terpercaya. Kesehatan Anda prioritas kami.</p>
    <div class="social">
      <a href="#"><i class="fab fa-facebook"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-youtube"></i></a>
    </div>
    <p style="font-size: 13px; margin-top: 10px;">&copy; {{ date('Y') }} ApotekSehat • Semua hak dilindungi</p>
  </footer>
</body>
</html>
