<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Menu') - RestoApp</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-color: #FF6B6B;
            --primary-dark: #EE5A52;
            --secondary-color: #4ECDC4;
            --accent-color: #FFE66D;
            --success-color: #51CF66;
            --dark-color: #2C3E50;
            --light-bg: #F8F9FA;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.1);
            --card-shadow-hover: 0 15px 40px rgba(0,0,0,0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
            padding-top: 80px;
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><rect width="60" height="60" fill="none"/><circle cx="30" cy="30" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
            z-index: -1;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-custom .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: 700;
            font-size: 1.8rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .navbar-custom .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-custom .nav-link {
            color: var(--dark-color) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.3s ease;
        }

        .navbar-custom .nav-link:hover::after {
            width: 80%;
        }

        .dropdown-menu-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 0.5rem;
            margin-top: 0.5rem;
            background: white;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-menu-custom .dropdown-item {
            padding: 0.7rem 1.2rem;
            border-radius: 10px;
            color: var(--dark-color);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .dropdown-menu-custom .dropdown-item:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            transform: translateX(5px);
        }

        .dropdown-menu-custom .dropdown-divider {
            margin: 0.5rem 0;
            opacity: 0.2;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, var(--success-color) 0%, #40c057 100%);
            color: white;
            border-radius: 50%;
            padding: 3px 7px;
            font-size: 0.7rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(81, 207, 102, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .menu-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: white;
            box-shadow: var(--card-shadow);
            position: relative;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
        }

        .menu-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--card-shadow-hover);
        }

        .menu-card:hover::before {
            opacity: 0.1;
        }

        .menu-card img {
            height: 220px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.4s ease;
        }

        .menu-card:hover img {
            transform: scale(1.1);
        }

        .menu-card .card-body {
            padding: 1.5rem;
            position: relative;
            z-index: 2;
        }

        .menu-card .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .menu-card .card-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--dark-color);
            margin: 0.5rem 0;
        }

        .menu-card .menu-price {
            color: var(--primary-color);
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-add-cart {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            width: 100%;
            padding: 0.85rem;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-add-cart::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transition: width 0.6s, height 0.6s;
        }

        .btn-add-cart:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }

        .category-filter {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 25px;
            box-shadow: var(--card-shadow);
            margin-bottom: 2.5rem;
        }

        .category-filter h5 {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .category-btn {
            margin: 0.5rem 0.25rem;
            border-radius: 25px;
            padding: 0.6rem 1.8rem;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: white;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(255, 107, 107, 0.1);
        }

        .category-btn:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(255, 107, 107, 0.3);
        }

        .category-btn.active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 6px 15px rgba(255, 107, 107, 0.3);
        }

        .floating-cart {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }

        .floating-cart-btn {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--success-color) 0%, #40c057 100%);
            color: white;
            border: none;
            font-size: 1.8rem;
            box-shadow: 0 8px 25px rgba(81, 207, 102, 0.4);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .floating-cart-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: inherit;
            animation: ripple 2s infinite;
        }

        @keyframes ripple {
            0% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.8;
            }
            100% {
                transform: translate(-50%, -50%) scale(1.5);
                opacity: 0;
            }
        }

        .floating-cart-btn:hover {
            transform: scale(1.15) rotate(10deg);
            box-shadow: 0 12px 35px rgba(81, 207, 102, 0.5);
        }

        .container {
            background: transparent;
        }

        .input-group-lg .form-control {
            border-radius: 15px 0 0 15px;
            border: 2px solid transparent;
            background: rgba(255, 255, 255, 0.95);
            padding: 0.8rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-group-lg .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
            background: white;
        }

        .input-group-lg .btn {
            border-radius: 0 15px 15px 0;
            padding: 0.8rem 2rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .input-group-lg .btn:hover {
            transform: translateX(-3px);
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .display-4 {
            color: white;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
            font-weight: 700;
        }

        .lead {
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .menu-card img {
                height: 180px;
            }

            .floating-cart-btn {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .navbar-custom .navbar-brand {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .category-btn {
                font-size: 0.85rem;
                padding: 0.5rem 1.2rem;
            }

            .menu-card .menu-price {
                font-size: 1.3rem;
            }
        }

        /* Footer Styles */
        .footer-section {
            background: linear-gradient(135deg, #2C3E50 0%, #34495E 100%);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: 5rem;
        }

        .footer-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: white;
        }

        .footer-text {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.4);
        }

        .footer-widget-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: white;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-widget-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border-radius: 2px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: var(--primary-color);
            transform: translateX(5px);
        }

        .footer-links a i {
            font-size: 0.8rem;
        }

        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact li {
            margin-bottom: 1rem;
            display: flex;
            align-items: start;
            gap: 1rem;
        }

        .footer-contact i {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-top: 0.2rem;
        }

        .footer-contact span {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 2.5rem 0 1.5rem;
        }

        .footer-bottom {
            padding-top: 1.5rem;
        }

        .copyright-text {
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
            font-size: 0.95rem;
        }

        .footer-bottom-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            justify-content: end;
        }

        .footer-bottom-links li {
            display: inline;
        }

        .footer-bottom-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .footer-bottom-links a:hover {
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .footer-section {
                padding: 3rem 0 1.5rem;
            }

            .footer-bottom-links {
                justify-content: center;
                flex-wrap: wrap;
            }

            .social-links {
                justify-content: center;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('customer.home') }}">
                <i class="bi bi-shop"></i> RestoApp
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.home') }}">
                            <i class="bi bi-house-door-fill me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="menuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-grid-fill me-1"></i> Menu
                        </a>
                        <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="menuDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('customer.menu') }}">
                                    <i class="bi bi-list-ul me-2"></i>Semua Menu
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('customer.menu', ['category' => 'makanan']) }}">
                                    <i class="bi bi-egg-fried me-2"></i>Makanan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('customer.menu', ['category' => 'minuman']) }}">
                                    <i class="bi bi-cup-straw me-2"></i>Minuman
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('customer.menu', ['category' => 'lainnya']) }}">
                                    <i class="bi bi-three-dots me-2"></i>Lain-lain
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            <i class="bi bi-info-circle-fill me-1"></i> Tentang Kami
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#footer">
                            <i class="bi bi-telephone-fill me-1"></i> Kontak
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer id="footer" class="footer-section">
        <div class="container">
            <div class="row g-4">
                <!-- About Column -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">
                        <h3 class="footer-title">
                            <i class="bi bi-shop"></i> RestoApp
                        </h3>
                        <p class="footer-text">
                            Restoran terbaik dengan cita rasa autentik dan pelayanan terbaik sejak 2010.
                            Kami berkomitmen memberikan pengalaman kuliner yang tak terlupakan.
                        </p>
                        <div class="social-links">
                            <a href="#" class="social-link">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="bi bi-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Links Column -->
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-widget-title">Menu Cepat</h4>
                        <ul class="footer-links">
                            <li><a href="{{ route('customer.home') }}"><i class="bi bi-chevron-right"></i> Home</a></li>
                            <li><a href="{{ route('customer.menu') }}"><i class="bi bi-chevron-right"></i> Menu</a></li>
                            <li><a href="#about"><i class="bi bi-chevron-right"></i> Tentang Kami</a></li>
                            <li><a href="#menu-khas"><i class="bi bi-chevron-right"></i> Menu Khas</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Menu Category Column -->
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-widget-title">Kategori</h4>
                        <ul class="footer-links">
                            <li><a href="{{ route('customer.menu', ['category' => 'makanan']) }}"><i class="bi bi-chevron-right"></i> Makanan</a></li>
                            <li><a href="{{ route('customer.menu', ['category' => 'minuman']) }}"><i class="bi bi-chevron-right"></i> Minuman</a></li>
                            <li><a href="{{ route('customer.menu', ['category' => 'lainnya']) }}"><i class="bi bi-chevron-right"></i> Lain-lain</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact Column -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-widget-title">Hubungi Kami</h4>
                        <ul class="footer-contact">
                            <li>
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Jl. Kuliner No. 123, Jakarta Selatan</span>
                            </li>
                            <li>
                                <i class="bi bi-telephone-fill"></i>
                                <span>+62 812-3456-7890</span>
                            </li>
                            <li>
                                <i class="bi bi-envelope-fill"></i>
                                <span>info@restoapp.com</span>
                            </li>
                            <li>
                                <i class="bi bi-clock-fill"></i>
                                <span>Senin - Minggu: 10:00 - 22:00</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr class="footer-divider">

            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="copyright-text">
                            &copy; 2024 <strong>RestoApp</strong>. All Rights Reserved.
                        </p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <ul class="footer-bottom-links">
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Service</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Cart Button -->
    <div class="floating-cart d-lg-block">
        <button class="floating-cart-btn" onclick="window.location='{{ route('customer.checkout') }}'">
            <i class="bi bi-cart3"></i>
            <span class="cart-badge" id="cartCount">0</span>
        </button>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Setup CSRF token for AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Update cart count on load
        updateCartCount();

        function updateCartCount() {
            fetch('{{ route('customer.cart.count') }}')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('cartCount').textContent = data.count;
                    if (data.count > 0) {
                        document.querySelector('.floating-cart').style.display = 'block';
                    }
                });
        }

    </script>

    @stack('scripts')
</body>
</html>
