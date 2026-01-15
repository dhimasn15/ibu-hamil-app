<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan Ibu Hamil & Menyusui - Kampung Ilmu Purwakarta</title>
    <link rel="icon" href="https://kampungilmu.org/wp-content/uploads/2023/03/LOGO-KAMPUNG-ILMU.png" type="image/x-icon">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a86ff;
            --accent-color: #4cc9f0;
            --dark-color: #2b2d42;
            --light-color: #f8f9fa;
            --success-color: #38b000;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark-color);
            overflow-x: hidden;
            line-height: 1.6;
        }
        
        /* Navbar */
        .navbar {
            transition: all 0.3s ease;
            padding: 20px 0;
            background-color: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .navbar.scrolled {
            padding: 12px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand img {
            height: 40px;
            transition: all 0.3s ease;
        }
        
        .nav-link {
            font-weight: 500;
            margin: 0 12px;
            position: relative;
            color: var(--dark-color) !important;
        }
        
        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            bottom: 0;
            left: 0;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover:after,
        .nav-link.active:after {
            width: 100%;
        }
        
        .btn-login {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 20px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.95), rgba(248, 249, 250, 0.98));
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1581056771107-24ca5f033842?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
            opacity: 0.05;
            z-index: -1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .kampung-logo {
            max-height: 100px;
            margin-bottom: 1.5rem;
            transition: all 0.5s ease;
        }
        
        .hero-title {
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero-subtitle {
            font-weight: 400;
            color: #495057;
            max-width: 600px;
        }
        
        /* Feature Cards */
        .feature-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            background-color: white;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            color: var(--secondary-color);
            transform: scale(1.1);
        }
        
        /* Sections */
        .section {
            padding: 100px 0;
            position: relative;
        }
        
        .section-title {
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .section-subtitle {
            color: #6c757d;
            max-width: 700px;
            margin: 0 auto 50px;
        }
        
        /* About Section */
        .about-section {
            background-color: var(--light-color);
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-weight: 400;
            opacity: 0.9;
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-color);
            color: white;
            margin-top: -30px;
             bottom: -100px;
        }
        
        .footer-logo {
            height: 60px;
            margin-bottom: 1.5rem;
        }
        
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            font-size: 1.1rem;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background-color: var(--primary-color);
            transform: translateY(-3px);
            color: white;
        }
        
        .footer-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: block;
            margin-bottom: 8px;
        }
        
        .footer-link:hover {
            color: white;
            transform: translateX(5px);
        }
        
        /* QR Button Styles */
        .btn-scan-qr {
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 8px 20px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .btn-scan-qr:hover {
            background-color: #2d8d00;
            transform: translateY(-2px);
            color: white;
        }
        
        /* QR Modal Styles */
        .qr-modal .modal-content {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .qr-preview-container {
            width: 100%;
            height: 300px;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        
        #qr-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .qr-scan-line {
            position: absolute;
            width: 80%;
            height: 2px;
            background-color: var(--primary-color);
            animation: scanLine 2s infinite;
        }
        
        @keyframes scanLine {
            0% { top: 10%; }
            100% { top: 90%; }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        .animate-fade {
            animation: fadeIn 1s ease forwards;
        }
        
        .animate-slide-up {
            animation: slideInUp 0.8s ease forwards;
        }
        
        .animate-delay-1 {
            animation-delay: 0.2s;
        }
        
        .animate-delay-2 {
            animation-delay: 0.4s;
        }
        
        .animate-delay-3 {
            animation-delay: 0.6s;
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Utility Classes */
        .rounded-lg {
            border-radius: 16px;
        }
        
        .shadow-soft {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.03);
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 100px 0 60px;
                min-height: auto;
            }
            
            .section {
                padding: 60px 0;
            }
            
            .navbar-brand img {
                height: 32px;
            }
            
            .hero-title {
                font-size: 2.2rem;
            }
            
            .qr-preview-container {
                height: 250px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.8rem;
            }
            
            .qr-preview-container {
                height: 200px;
            }
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target=".navbar">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://kampungilmu.org/wp-content/uploads/2023/03/LOGO-KAMPUNG-ILMU.png" alt="Kampung Ilmu">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                    <li class="nav-item ms-lg-3 my-2 my-lg-0">
                        <a href="{{ route('login') }}" class="btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="hero-content">
                        <h1 class="hero-title display-4 animate-slide-up">Sistem Pendataan Ibu Hamil & Menyusui</h1>
                        <p class="hero-subtitle mb-4 animate-slide-up animate-delay-1">
                            Platform digital terintegrasi untuk memantau kesehatan ibu hamil dan menyusui di wilayah Purwakarta.
                            Memberikan akses cepat dan akurat terhadap data kesehatan maternal.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mb-4 animate-slide-up animate-delay-2">
                            <div class="d-flex align-items-center bg-white p-3 rounded-lg shadow-soft">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Pencatatan terintegrasi</span>
                            </div>
                            <div class="d-flex align-items-center bg-white p-3 rounded-lg shadow-soft">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Pemantauan berkala</span>
                            </div>
                        </div>
                        <div class="animate-slide-up animate-delay-3">
                            <a href="#about" class="btn btn-primary btn-lg px-4 py-3 me-2">
                                <i class="bi bi-arrow-down-circle me-1"></i> Pelajari Lebih
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4 py-3 me-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                            </a>
                            <button class="btn btn-scan-qr btn-lg px-4 py-3 mt-2 mt-md-0" data-bs-toggle="modal" data-bs-target="#qrModal">
                                <i class="bi bi-qr-code-scan me-1"></i> Scan QR Ibu
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 animate-slide-up animate-delay-2">
                    <div class="text-center">
                        <img src="{{ asset('images/kampung.png') }}" alt="Ibu Hamil" class="img-fluid rounded-lg shadow-soft hover-scale animate-float" style="max-height: 500px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="animate-slide-up">
                        <div class="stat-number">
                            {{ $ibuHamils instanceof \Illuminate\Pagination\LengthAwarePaginator ? $ibuHamils->total() : $ibuHamils->count() }}
                        </div>
                        <div class="stat-label">Ibu Terdaftar</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="animate-slide-up animate-delay-1">
                        <div class="stat-number">
                            {{ $ibuHamilsAll->where('kategori', 'ibu_hamil')->count() }}
                        </div>
                        <div class="stat-label">Ibu Hamil</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="animate-slide-up animate-delay-2">
                        <div class="stat-number">
                            {{ $ibuHamilsAll->where('kategori', 'menyusui')->count() }}
                        </div>
                        <div class="stat-label">Ibu Menyusui</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="animate-slide-up animate-delay-3">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Akses Data</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section about-section" id="about">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title animate-slide-up">Tentang Kampung Ilmu</h2>
                    <p class="section-subtitle animate-slide-up animate-delay-1">
                        Wadah baru yang tengah dirintis dengan tujuan untuk membangun karakter, mengembangkan ilmu pengetahuan 
                        dan keterampilan serta tempat berbagi pengalaman yang diselenggarakan secara partisipatif dan integratif.
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4 animate-slide-up animate-delay-1">
                    <div class="feature-card p-4 h-100">
                        <div class="text-center mb-4">
                            <i class="bi bi-people-fill feature-icon"></i>
                        </div>
                        <h4 class="text-center mb-3">Komunitas Pembelajar</h4>
                        <p class="text-center text-muted">Tempat berkumpulnya para pembelajar yang ingin meningkatkan pengetahuan dan keterampilan hidup.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-slide-up animate-delay-2">
                    <div class="feature-card p-4 h-100">
                        <div class="text-center mb-4">
                            <i class="bi bi-heart-pulse feature-icon"></i>
                        </div>
                        <h4 class="text-center mb-3">Kesehatan Ibu & Anak</h4>
                        <p class="text-center text-muted">Fokus pada peningkatan kesehatan maternal dan anak melalui program terpadu.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-slide-up animate-delay-3">
                    <div class="feature-card p-4 h-100">
                        <div class="text-center mb-4">
                            <i class="bi bi-lightbulb feature-icon"></i>
                        </div>
                        <h4 class="text-center mb-3">Pengembangan Masyarakat</h4>
                        <p class="text-center text-muted">Membangun masyarakat melalui pendidikan dan pemberdayaan berbasis komunitas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="features">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title animate-slide-up">Fitur Sistem Pendataan</h2>
                    <p class="section-subtitle animate-slide-up animate-delay-1">Platform kami menyediakan berbagai fitur untuk memudahkan pendataan dan pemantauan kesehatan ibu hamil</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 animate-slide-up">
                    <div class="feature-card p-4 h-100">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-inline-block">
                                <i class="bi bi-person-vcard fs-3"></i>
                            </div>
                        </div>
                        <h4 class="text-center mb-3">Pendataan Lengkap</h4>
                        <p class="text-center text-muted">Mencatat data lengkap ibu hamil termasuk riwayat kesehatan dan koordinat lokasi</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 animate-slide-up animate-delay-1">
                    <div class="feature-card p-4 h-100">
                        <div class="text-center mb-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-inline-block">
                                <i class="bi bi-map fs-3"></i>
                            </div>
                        </div>
                        <h4 class="text-center mb-3">Pemetaan Digital</h4>
                        <p class="text-center text-muted">Visualisasi data berbasis peta untuk memudahkan pemantauan wilayah</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 animate-slide-up animate-delay-2">
                    <div class="feature-card p-4 h-100">
                        <div class="text-center mb-4">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 d-inline-block">
                                <i class="bi bi-clipboard2-pulse fs-3"></i>
                            </div>
                        </div>
                        <h4 class="text-center mb-3">Pemantauan Kesehatan</h4>
                        <p class="text-center text-muted">Sistem pemantauan berkala kondisi kesehatan ibu hamil dan menyusui</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 animate-slide-up animate-delay-3">
                    <div class="feature-card p-4 h-100">
                        <div class="text-center mb-4">
                            <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 d-inline-block">
                                <i class="bi bi-graph-up-arrow fs-3"></i>
                            </div>
                        </div>
                        <h4 class="text-center mb-3">Analisis Data</h4>
                        <p class="text-center text-muted">Laporan dan analisis data untuk pengambilan keputusan yang tepat</p>
                    </div>
                </div>
            </div>
        </div>
    </sectiodivn>

    <!-- QR Modal -->
    <div class="modal fade qr-modal" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrModalLabel">Scan QR Code Ibu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="stopScanner()"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="qr-preview-container">
                        <video id="qr-video" playsinline></video>
                        <div class="qr-scan-line"></div>
                    </div>
                    <div class="p-3 text-center">
                        <p class="text-muted">Arahkan kamera ke QR Code yang diberikan untuk mengakses data ibu</p>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-outline-secondary" onclick="stopScanner()" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="section" id="contact">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 animate-slide-up">
                    <img src="https://kampungilmu.org/wp-content/uploads/2023/03/LOGO-KAMPUNG-ILMU.png" alt="Kampung Ilmu Logo" class="footer-logo">
                    <p class="mb-4">Tempat berkumpulnya para Pembelajar yang ingin meningkatkan pengetahuan dan keterampilan hidup.</p>
                    <div class="mb-4">
                        <a href="https://www.instagram.com/kampungilmupurwakarta?igsh=MW1oemdvNGlxbHk5MQ==" target="_blank" class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.youtube.com/@kampungilmupurwakarta" target="_blank" class="social-icon"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-4 animate-slide-up animate-delay-1">
                    <h5 class="mb-4">Kontak Kami</h5>
                    <p class="mb-3"><i class="bi bi-geo-alt-fill me-2"></i> Cisarua, Tegalwaru Purwakarta</p>
                    <p class="mb-3"><i class="bi bi-telephone-fill me-2"></i> 0812-9272-0008</p>
                    <p class="mb-3"><i class="bi bi-envelope-fill me-2"></i> kampungilmupwkt@gmail.com</p>
                </div>
                
                <div class="col-lg-4 animate-slide-up animate-delay-2">
                    <h5 class="mb-4">Tautan Cepat</h5>
                    <a href="#home" class="footer-link">Beranda</a>
                    <a href="#about" class="footer-link">Tentang Kami</a>
                    <a href="#features" class="footer-link">Fitur Sistem</a>
                    <a href="{{ route('login') }}" class="footer-link">Login Admin</a>
                </div>
            </div>
            
            <hr class="my-5 bg-light opacity-10">
            
            <div class="row">
                <div class="col-md-12 text-center animate-fade">
                    <p class="small mb-0">©2025 Program Studi Informatika Universitas Pembangunan Jaya & Kampung Ilmu Purwakarta. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                document.querySelector('.navbar-brand img').style.height = '32px';
            } else {
                navbar.classList.remove('scrolled');
                document.querySelector('.navbar-brand img').style.height = '40px';
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Update active nav link
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        });
        
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.animate-slide-up, .animate-fade');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { 
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });
            
            animateElements.forEach(el => {
                el.style.opacity = 0;
                if (el.classList.contains('animate-slide-up')) {
                    el.style.transform = 'translateY(30px)';
                }
                observer.observe(el);
            });
        });
        
        // QR Scanner Functionality
        let scanner = null;
        
        function startScanner() {
            scanner = new Instascan.Scanner({ 
                video: document.getElementById('qr-video'),
                mirror: false
            });
            
          scanner.addListener('scan', function(content) {
    console.log('Scanned raw:', content);

    // Kalau hasil scan adalah URL, ambil bagian terakhir (ID)
    let kode = content;
    if (content.includes('/')) {
        let parts = content.split('/');
        kode = parts[parts.length - 1]; // Ambil segmen terakhir
    }

    console.log('Scanned kode:', kode);
    window.location.href = '/scan-detail/' + kode;
});


            
            Instascan.Camera.getCameras().then(function(cameras) {
                if (cameras.length > 0) {
                    // Prefer rear camera if available
                    const rearCamera = cameras.find(c => c.name.toLowerCase().includes('back')) || cameras[0];
                    scanner.start(rearCamera);
                } else {
                    console.error('No cameras found.');
                    alert('Tidak dapat mengakses kamera. Pastikan Anda memberikan izin akses kamera.');
                }
            }).catch(function(e) {
                console.error(e);
                alert('Terjadi kesalahan saat mengakses kamera: ' + e);
            });
        }
        
        function stopScanner() {
            if (scanner) {
                scanner.stop();
            }
        }
        
        // Initialize scanner when modal is shown
        document.getElementById('qrModal').addEventListener('shown.bs.modal', startScanner);
        document.getElementById('qrModal').addEventListener('hidden.bs.modal', stopScanner);
    </script>
</body>
</html>