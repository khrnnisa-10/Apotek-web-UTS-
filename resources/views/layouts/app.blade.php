<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Sehatin.id')</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- AOS Animations -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9, #a5d6a7);
            font-family: 'Poppins', sans-serif;
            color: #2e4a46;
            min-height: 100vh;
        }

        nav.navbar {
            background: rgba(0, 150, 136, 0.35);
            backdrop-filter: blur(8px);
            transition: all .3s ease;
        }
        nav.navbar.scrolled {
            background: rgba(0, 150, 136, 0.85) !important;
            box-shadow: 0 5px 20px rgba(0, 150, 136, 0.3);
        }

        .navbar-brand {
            font-weight: 700;
            color: #fff !important;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #ffffffcc !important;
            font-weight: 500;
            transition: 0.2s;
        }
        .nav-link:hover {
            color: #fff !important;
        }

        main {
            margin-top: 6rem;
        }

        .card-custom {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 6px 16px rgba(0, 150, 136, 0.2);
        }

        footer {
            background: #004d40;
            color: #e0f2f1;
            padding: 1.2rem;
            text-align: center;
            margin-top: 3rem;
            position: relative;
        }
        footer::before {
            content: "🌿";
            position: absolute;
            left: 15px;
        }
        footer::after {
            content: "🌱";
            position: absolute;
            right: 15px;
        }

        .btn-primary {
            background-color: #009688;
            border: none;
        }
        .btn-primary:hover {
            background-color: #00796b;
        }
    </style>
</head>
<body>
    <!-- ✅ NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">
                <i class="bi bi-hospital me-2"></i> Sehatin.id
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('obat.index') }}">Data Obat</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('supplier.index') }}">Data Supplier</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kontak') }}">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('konsultasi.index') }}">Konsultasi</a></li>

                    @guest
                        <li class="nav-item ms-lg-3"><a class="btn btn-light text-success" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item ms-2"><a class="btn btn-outline-light" href="{{ route('register') }}">Daftar</a></li>
                    @else
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="bi bi-person-badge me-2"></i> Dashboard
                                </a></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- ✅ KONTEN HALAMAN -->
    <main class="container" data-aos="fade-up" data-aos-duration="800">
        <div class="card-custom mt-4">
            @yield('content')
        </div>
    </main>

    <!-- ✅ FOOTER -->
    <footer>
        © {{ date('Y') }} Apotek SehatBersama - Lebih Dekat dengan Kesehatanmu 🌿
    </footer>

    <!-- ✅ SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ once: true });
        const nav = document.querySelector('nav.navbar');
        window.addEventListener('scroll', () => {
            if(window.scrollY > 40){ nav.classList.add('scrolled'); }
            else{ nav.classList.remove('scrolled'); }
        });
    </script>
</body>
</html>
