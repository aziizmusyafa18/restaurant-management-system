@extends('customer.layout')

@section('title', 'Home - RestoApp')

@section('content')
<!-- Alerts -->
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

<!-- Hero Section -->
<section id="hero" class="hero-home">
    <div class="hero-overlay"></div>
    <div class="hero-content-home text-center">
        <div class="hero-badge-group mb-4">
            <span class="hero-badge-home">
                <i class="bi bi-star-fill me-2"></i>Restoran Terbaik 2024
            </span>
        </div>
        <h1 class="hero-title animate-fade-in">Selamat Datang di RestoApp</h1>
        <p class="hero-subtitle animate-fade-in-delay">
            Nikmati Cita Rasa Autentik dengan Sentuhan Modern<br>
            Pengalaman Kuliner yang Tak Terlupakan Menanti Anda
        </p>
        <div class="hero-buttons animate-fade-in-delay-2">
            <a href="{{ route('customer.menu') }}" class="btn btn-hero btn-primary-hero">
                <i class="bi bi-book me-2"></i>Lihat Menu
            </a>
            <a href="#about" class="btn btn-hero btn-secondary-hero">
                <i class="bi bi-info-circle me-2"></i>Tentang Kami
            </a>
        </div>
        <div class="hero-stats mt-5">
            <div class="stat-item">
                <h3><i class="bi bi-people-fill"></i> 10K+</h3>
                <p>Pelanggan Puas</p>
            </div>
            <div class="stat-item">
                <h3><i class="bi bi-star-fill"></i> 4.9</h3>
                <p>Rating Terbaik</p>
            </div>
            <div class="stat-item">
                <h3><i class="bi bi-award-fill"></i> 15+</h3>
                <p>Penghargaan</p>
            </div>
        </div>
    </div>
    <div class="scroll-indicator">
        <i class="bi bi-chevron-down"></i>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800" alt="Restoran" class="about-image">
                    <div class="about-badge">
                        <i class="bi bi-trophy-fill"></i>
                        <span>Sejak 2010</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <h5 class="section-subtitle">Tentang Kami</h5>
                    <h2 class="section-title">Sejarah RestoApp</h2>
                    <p class="about-text">
                        Didirikan pada tahun 2010, RestoApp telah menjadi destinasi kuliner favorit bagi ribuan pelanggan.
                        Kami memulai perjalanan dari sebuah warung kecil dengan mimpi besar untuk menghadirkan cita rasa
                        autentik yang memadukan tradisi dan inovasi modern.
                    </p>
                    <p class="about-text">
                        Dengan pengalaman lebih dari 14 tahun, kami terus berkomitmen untuk memberikan pengalaman kuliner
                        terbaik dengan menggunakan bahan-bahan berkualitas premium dan resep warisan turun temurun yang
                        telah disempurnakan dari generasi ke generasi.
                    </p>
                    <div class="about-features">
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Bahan Berkualitas Premium</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Chef Berpengalaman</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Resep Warisan Turun Temurun</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Pelayanan Ramah & Cepat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Khas Section -->
<section id="menu-khas" class="menu-khas-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="section-subtitle">Menu Spesial</h5>
            <h2 class="section-title">Menu Khas Kami</h2>
            <p class="section-description">Pilihan menu terbaik yang menjadi favorit pelanggan kami</p>
        </div>

        <div class="row g-4">
            <!-- Menu Item 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="menu-khas-card">
                    <div class="menu-khas-image">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500" alt="Nasi Goreng Special">
                        <div class="menu-khas-badge">Best Seller</div>
                    </div>
                    <div class="menu-khas-body">
                        <h4>Nasi Goreng Special</h4>
                        <p>Nasi goreng dengan resep rahasia, telur mata sapi, dan topping spesial</p>
                        <div class="menu-khas-footer">
                            <span class="price">Rp 35.000</span>
                            <div class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <span>5.0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Item 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="menu-khas-card">
                    <div class="menu-khas-image">
                        <img src="https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=500" alt="Ayam Bakar Madu">
                        <div class="menu-khas-badge chef-choice">Chef's Choice</div>
                    </div>
                    <div class="menu-khas-body">
                        <h4>Ayam Bakar Madu</h4>
                        <p>Ayam bakar dengan bumbu madu spesial, disajikan dengan sambal dan lalapan segar</p>
                        <div class="menu-khas-footer">
                            <span class="price">Rp 42.000</span>
                            <div class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>4.8</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Item 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="menu-khas-card">
                    <div class="menu-khas-image">
                        <img src="https://images.unsplash.com/photo-1546173159-315724a31696?w=500" alt="Es Teh Manis Special">
                        <div class="menu-khas-badge new">New</div>
                    </div>
                    <div class="menu-khas-body">
                        <h4>Es Teh Manis Special</h4>
                        <p>Teh manis dengan campuran lemon dan mint yang menyegarkan</p>
                        <div class="menu-khas-footer">
                            <span class="price">Rp 8.000</span>
                            <div class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>4.7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('customer.menu') }}" class="btn btn-view-menu">
                <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Semua Menu
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="section-subtitle">Testimoni</h5>
            <h2 class="section-title">Apa Kata Mereka?</h2>
            <p class="section-description">Pengalaman nyata dari pelanggan setia kami</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=FF6B6B&color=fff" alt="Budi Santoso">
                        <div>
                            <h5>Budi Santoso</h5>
                            <div class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        "Makanannya enak banget! Nasi goreng specialnya juara. Pelayanannya juga ramah dan cepat.
                        Pasti balik lagi!"
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="https://ui-avatars.com/api/?name=Sarah+Wijaya&background=4ECDC4&color=fff" alt="Sarah Wijaya">
                        <div>
                            <h5>Sarah Wijaya</h5>
                            <div class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        "Tempatnya nyaman dan bersih. Menu yang ditawarkan beragam dan harganya terjangkau.
                        Recommended banget!"
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="https://ui-avatars.com/api/?name=Ahmad+Fauzi&background=FFE66D&color=333" alt="Ahmad Fauzi">
                        <div>
                            <h5>Ahmad Fauzi</h5>
                            <div class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        "Ayam bakar madunya mantap! Bumbunya meresap dan rasanya pas. Jadi langganan deh!"
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Hero Home */
    .hero-home {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        overflow: hidden;
    }

    .hero-home::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        animation: float 20s linear infinite;
    }

    @keyframes float {
        0% { transform: translateY(0); }
        100% { transform: translateY(-100px); }
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.3);
    }

    .hero-content-home {
        position: relative;
        z-index: 2;
        color: white;
        padding: 2rem;
    }

    .hero-badge-home {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.7rem 1.5rem;
        border-radius: 30px;
        font-weight: 600;
        border: 2px solid rgba(255, 255, 255, 0.3);
        display: inline-block;
        animation: pulse 2s infinite;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        margin: 2rem 0 1rem;
        text-shadow: 3px 3px 10px rgba(0,0,0,0.3);
    }

    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 2.5rem;
        line-height: 1.8;
        text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
    }

    .hero-buttons {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-hero {
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-primary-hero {
        background: linear-gradient(135deg, #FF6B6B 0%, #EE5A52 100%);
        color: white;
        border: none;
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    }

    .btn-primary-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 107, 107, 0.5);
        color: white;
    }

    .btn-secondary-hero {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        color: white;
        border: 2px solid white;
    }

    .btn-secondary-hero:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 4rem;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
    }

    .stat-item h3 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stat-item p {
        font-size: 1rem;
        opacity: 0.9;
    }

    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 2rem;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
        40% { transform: translateX(-50%) translateY(-10px); }
        60% { transform: translateX(-50%) translateY(-5px); }
    }

    /* About Section */
    .about-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    .section-subtitle {
        color: var(--primary-color);
        font-weight: 600;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 0.5rem;
    }

    .section-title {
        font-size: 3rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 1rem;
    }

    .section-description {
        font-size: 1.1rem;
        color: #6c757d;
    }

    .about-image-wrapper {
        position: relative;
    }

    .about-image {
        width: 100%;
        border-radius: 25px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }

    .about-badge {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 1.5rem 2rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
        text-align: center;
    }

    .about-badge i {
        font-size: 2rem;
        display: block;
        margin-bottom: 0.5rem;
    }

    .about-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #555;
        margin-bottom: 1.5rem;
    }

    .about-features {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-top: 2rem;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        color: var(--dark-color);
    }

    .feature-item i {
        color: var(--success-color);
        font-size: 1.5rem;
    }

    /* Menu Khas Section */
    .menu-khas-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
    }

    .menu-khas-section .section-subtitle,
    .menu-khas-section .section-title,
    .menu-khas-section .section-description {
        color: white;
    }

    .menu-khas-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        height: 100%;
    }

    .menu-khas-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    }

    .menu-khas-image {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .menu-khas-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .menu-khas-card:hover .menu-khas-image img {
        transform: scale(1.1);
    }

    .menu-khas-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
    }

    .menu-khas-badge.chef-choice {
        background: linear-gradient(135deg, var(--secondary-color) 0%, #3dbab1 100%);
        box-shadow: 0 4px 15px rgba(78, 205, 196, 0.4);
    }

    .menu-khas-badge.new {
        background: linear-gradient(135deg, var(--accent-color) 0%, #f5d547 100%);
        color: var(--dark-color);
        box-shadow: 0 4px 15px rgba(255, 230, 109, 0.4);
    }

    .menu-khas-body {
        padding: 1.5rem;
    }

    .menu-khas-body h4 {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 0.75rem;
    }

    .menu-khas-body p {
        color: #6c757d;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .menu-khas-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .menu-khas-footer .price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .menu-khas-footer .rating {
        color: #ffc107;
    }

    .menu-khas-footer .rating span {
        color: var(--dark-color);
        font-weight: 600;
        margin-left: 0.5rem;
    }

    .btn-view-menu {
        background: white;
        color: var(--primary-color);
        padding: 1rem 3rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        border: none;
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
    }

    .btn-view-menu:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 255, 255, 0.4);
        background: var(--primary-color);
        color: white;
    }

    /* Testimonials Section */
    .testimonials-section {
        background: rgba(255, 255, 255, 0.95);
    }

    .testimonial-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .testimonial-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .testimonial-header img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: 3px solid var(--primary-color);
    }

    .testimonial-header h5 {
        font-weight: 700;
        color: var(--dark-color);
        margin: 0;
    }

    .testimonial-header .rating {
        color: #ffc107;
        font-size: 0.85rem;
    }

    .testimonial-text {
        color: #555;
        line-height: 1.8;
        font-style: italic;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .hero-stats {
            gap: 2rem;
        }

        .stat-item h3 {
            font-size: 2rem;
        }

        .about-features {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
