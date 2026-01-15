<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan Ibu Hamil & Menyusui - Kampung Ilmu Purwakarta</title>
    <link rel="icon" href="https://kampungilmu.org/wp-content/uploads/2023/03/LOGO-KAMPUNG-ILMU.png" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Custom Style -->
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a86ff;
            --accent-color: #4cc9f0;
            --dark-color: #2b2d42;
            --light-color: #f8f9fa;
            --success-color: #38b000;
            --danger-color: #ef233c;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.95), rgba(248, 249, 250, 0.98));
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-size: cover;
            background-position: center;
            background-blend-mode: overlay;
            padding: 20px;
            color: var(--dark-color);
            line-height: 1.6;
            margin: 0;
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
        
        /* Main Container */
        .main-container {
            display: flex;
            max-width: 1200px;
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            animation: fadeIn 0.5s ease-out;
            margin-top: 80px;
        }
        
        /* Hero Section */
        .hero-section {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(30deg);
        }
        
        .hero-logo {
            width: 120px;
            margin-bottom: 1.5rem;
        }
        
        .hero-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }
        
        .hero-features {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
            position: relative;
            z-index: 1;
        }
        
        .hero-features li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .hero-features i {
            margin-right: 0.75rem;
            font-size: 1.2rem;
            color: var(--accent-color);
        }
        
        /* Login Section */
        .login-section {
            flex: 1;
            background-color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-header {
            margin-bottom: 2.5rem;
            text-align: center;
        }
        
        .login-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        
        .login-subtitle {
            color: #6c757d;
            font-size: 0.95rem;
        }
        
        .form-control {
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        
        .btn-login {
            background-color: var(--primary-color);
            border: none;
            padding: 12px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
            color: white;
            font-size: 1rem;
        }
        
        .btn-login:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            color: white;
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .divider::before {
            margin-right: 1rem;
        }
        
        .divider::after {
            margin-left: 1rem;
        }
        
        .qr-login-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            padding: 10px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            width: 100%;
            margin-bottom: 1rem;
        }
        
        .qr-login-btn:hover {
            color: var(--secondary-color);
            background-color: rgba(67, 97, 238, 0.05);
            transform: translateY(-2px);
        }
        
        .qr-modal-content {
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }
        
        .qr-preview {
            width: 100%;
            height: 300px;
            border: 2px dashed var(--primary-color);
            border-radius: 8px;
            position: relative;
            overflow: hidden;
            animation: pulseBorder 2s infinite;
            background-color: #f8f9fa;
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
        
        /* Footer Links */
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }
        
        .footer-links a {
            color: #6c757d;
            font-size: 0.85rem;
            transition: color 0.3s ease;
            text-decoration: none;
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulseBorder {
            0%, 100% {
                border-color: var(--primary-color);
                box-shadow: 0 0 10px rgba(67, 97, 238, 0.2);
            }
            50% {
                border-color: var(--accent-color);
                box-shadow: 0 0 20px rgba(67, 97, 238, 0.3);
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .main-container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .hero-section {
                padding: 2rem;
                text-align: center;
            }
            
            .hero-features {
                text-align: left;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }
            
            .login-section {
                padding: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .main-container {
                border-radius: 15px;
            }
            
            .hero-title {
                font-size: 1.75rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 576px) {
            .hero-section {
                padding: 1.5rem;
            }
            
            .hero-logo {
                width: 100px;
            }
            
            .hero-title {
                font-size: 1.5rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .login-section {
                padding: 2rem 1.5rem;
            }
            
            .login-title {
                font-size: 1.3rem;
            }
            
            .form-control {
                padding: 10px 14px;
            }
            
            .btn-login {
                padding: 10px;
            }
            
            .qr-preview {
                height: 250px;
            }
        }
        
        @media (max-width: 400px) {
            .hero-section {
                padding: 1.25rem;
            }
            
            .login-section {
                padding: 1.75rem 1.25rem;
            }
            
            .divider {
                margin: 1.25rem 0;
            }
            
            .footer-links {
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>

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
                        <a class="nav-link" href="{{ route('welcome') }}">Beranda</a>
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
    <div class="main-container">
        <!-- Hero Section -->
        <div class="hero-section">
            <img src="https://kampungilmu.org/wp-content/uploads/2023/03/LOGO-KAMPUNG-ILMU.png" alt="Kampung Ilmu" class="hero-logo">
            <h1 class="hero-title">Sistem Pendataan Ibu Hamil & Menyusui</h1>
            <p class="hero-subtitle">Kampung Ilmu Purwakarta</p>
            
            <ul class="hero-features">
                <li><i class="bi bi-check-circle-fill"></i> Pendataan terintegrasi</li>
                <li><i class="bi bi-check-circle-fill"></i> Monitoring kesehatan</li>
                <li><i class="bi bi-check-circle-fill"></i> Notifikasi penting</li>
                <li><i class="bi bi-check-circle-fill"></i> Laporan perkembangan</li>
            </ul>
            
        </div>
        
        <!-- Login Section -->
        <div class="login-section">
            <div class="login-header">
                <h2 class="login-title">Masuk ke Akun Anda</h2>
                <p class="login-subtitle">Gunakan email dan password yang terdaftar</p>
            </div>
            
            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="contoh@email.com">
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Masukkan password">
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-primary small">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-login w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                </button>
                
                <div class="divider">atau</div>
                
                <a href="javascript:void(0);" class="qr-login-btn" data-bs-toggle="modal" data-bs-target="#qrModal">
                    <i class="bi bi-qr-code-scan me-2"></i> Masuk dengan QR Code
                </a>
                
                <!-- Back Button -->
                <a href="{{ route('welcome') }}" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
                </a>
            </form>
            

        </div>
    </div>

    <!-- QR Login Modal -->
    <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content qr-modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrModalLabel">Scan QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="stopScanner()"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <div id="qr-preview" class="qr-preview mx-auto mb-3"></div>
                    <p class="text-muted">Arahkan kamera ke QR Code akun Anda</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-outline-secondary" onclick="stopScanner()" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let qrScanner;

        function startScanner() {
            qrScanner = new Html5Qrcode("qr-preview");
            qrScanner.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: 250 },
                qrCodeMessage => {
                    qrScanner.stop().then(() => {
                        fetch("{{ route('login.qr.process') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ qr_code: qrCodeMessage })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.location.href = data.redirect;
                            } else {
                               Swal.fire({
    icon: 'error',
    title: 'QR Code Tidak Valid',
    text: data.message || "Silakan coba lagi dengan QR Code yang benar.",
    confirmButtonText: 'OK',
    confirmButtonColor: '#4361ee'
});

                                startScanner();
                            }
                        })
                        .catch(error => {
                            console.error("Error:", error);
                           Swal.fire({
    icon: 'error',
    title: 'Kesalahan Sistem',
    text: "Terjadi kesalahan saat memproses QR Code.",
    confirmButtonText: 'Tutup',
    confirmButtonColor: '#ef233c'
});

                            startScanner();
                        });
                    });
                },
                errorMessage => {
                    console.error("QR Scanner error:", errorMessage);
                }
            ).catch(err => {
                console.error("Scanner start error", err);
                Swal.fire({
    icon: 'warning',
    title: 'Akses Kamera Ditolak',
    text: "Pastikan Anda memberikan izin akses kamera agar bisa scan QR Code.",
    confirmButtonText: 'OK',
    confirmButtonColor: '#f39c12'
});

            });
        }

        function stopScanner() {
            if (qrScanner && qrScanner.isRunning()) {
                qrScanner.stop().then(() => {
                    console.log("QR Scanner stopped");
                }).catch(err => {
                    console.error("Stop failed", err);
                });
            }
        }

        document.getElementById('qrModal').addEventListener('shown.bs.modal', startScanner);
        document.getElementById('qrModal').addEventListener('hidden.bs.modal', stopScanner);
    </script>
</body>
</html>