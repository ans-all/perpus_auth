{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #e83e8c;
            --light-pink: #f8d7da;
            --dark-pink: #d63384;
            --pink-gradient: linear-gradient(135deg, #e83e8c 0%, #ff6b9d 100%);
            --background-color: #fff5f7;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--background-color);
            height: 100vh;
            overflow: hidden;
        }
        
        .navbar {
            background: var(--pink-gradient) !important;
            box-shadow: 0 2px 10px rgba(232, 62, 140, 0.2);
            padding: 0.8rem 0;
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.15);
        }
        
        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .navbar-dropdown {
            border: none;
            box-shadow: 0 5px 15px rgba(232, 62, 140, 0.15);
            border-radius: 8px;
            padding: 0.5rem 0;
            background-color: white;
        }
        
        .navbar-dropdown .dropdown-item {
            padding: 0.7rem 1.5rem;
            color: var(--dark-pink);
            transition: all 0.3s ease;
        }
        
        .navbar-dropdown .dropdown-item:hover {
            background-color: var(--light-pink);
            color: var(--dark-pink);
        }
        
        .login-wrapper {
            height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        
        .login-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(232, 62, 140, 0.15);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            border: 2px solid var(--light-pink);
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header h2 {
            color: var(--dark-pink);
            font-weight: bold;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--light-pink);
        }
        
        .login-header p {
            color: #666;
            font-size: 0.95rem;
            margin-top: 10px;
        }
        
        .login-icon {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        
        .login-icon .icon-circle {
            background: var(--pink-gradient);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
            box-shadow: 0 4px 15px rgba(232, 62, 140, 0.3);
        }
        
        .login-icon svg {
            width: 40px;
            height: 40px;
            color: white;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label-pink {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-pink);
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .form-control {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            color: #333;
            background-color: white;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(232, 62, 140, 0.25);
        }
        
        .form-control::placeholder {
            color: #adb5bd;
        }
        
        .btn-login {
            width: 100%;
            padding: 0.9rem;
            background: var(--pink-gradient);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
            box-shadow: 0 4px 12px rgba(232, 62, 140, 0.2);
        }
        
        .btn-login:hover {
            background: var(--dark-pink);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(232, 62, 140, 0.3);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            border-left: 4px solid transparent;
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .footer-text {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
            font-size: 0.9rem;
        }
        
        .footer-text a {
            color: var(--primary-pink);
            text-decoration: none;
            font-weight: 500;
        }
        
        .footer-text a:hover {
            text-decoration: underline;
            color: var(--dark-pink);
        }
        
        /* Responsive untuk mobile */
        @media (max-height: 700px) {
            .login-wrapper {
                padding: 1rem;
                height: calc(100vh - 60px);
            }
            
            .login-card {
                padding: 2rem 1.5rem;
                max-height: 90vh;
                overflow-y: auto;
            }
            
            .login-header h2 {
                font-size: 1.5rem;
            }
            
            .login-icon .icon-circle {
                width: 70px;
                height: 70px;
            }
        }
        
        @media (max-width: 576px) {
            .login-card {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            .login-header h2 {
                font-size: 1.5rem;
            }
        }
        
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        
        /* Scrollbar styling untuk mobile jika konten overflow */
        .login-card::-webkit-scrollbar {
            width: 6px;
        }
        
        .login-card::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .login-card::-webkit-scrollbar-thumb {
            background: var(--primary-pink);
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="/beranda">
                <i class="fas fa-book-open me-2"></i>
                Perpustakaan Digital
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="/beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/buku">Koleksi Buku</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user me-1"></i> Akun
                        </a>
                        <ul class="dropdown-menu navbar-dropdown" aria-labelledby="navbarDropdown">
                            @if(!session('is_login'))
                            <li><a class="dropdown-item" href="/login">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login
                            </a></li>
                            @else
                            <li><a class="dropdown-item" href="/logout">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </a></li>
                            @endif
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Container -->
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <div class="icon-circle">
                        <i class="fas fa-user fa-2x"></i>
                    </div>
                </div>
                <h2>Masuk ke Akun</h2>
                <p>Selamat datang kembali! Silakan login untuk melanjutkan</p>
            </div>

            {{-- Tampilkan error --}}
            @if(session('error'))
            <div class="alert alert-error alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            {{-- Tampilkan success --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-error alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> 
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="form-group">
                    <label class="form-label-pink" for="nama">Nama Pengguna</label>
                    <input type="text"
                        id="nama"
                        name="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        placeholder="Masukkan nama pengguna"
                        required
                        autofocus
                        value="{{ old('nama') }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label-pink" for="sandi">Kata Sandi</label>
                    <input type="password"
                        id="sandi"
                        name="sandi"
                        class="form-control @error('sandi') is-invalid @enderror"
                        placeholder="Masukkan kata sandi"
                        required>
                    @error('sandi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Masuk ke Sistem
                </button>
            </form>
            
            <div class="footer-text">
                <p>Belum punya akun? <a href="#">Hubungi Administrator</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Efek fokus pada input
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');
            
            inputs.forEach(input => {
                // Efek saat input aktif
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    if (this.value === '') {
                        this.parentElement.classList.remove('focused');
                    }
                });
                
                // Cek jika input sudah memiliki nilai (setelah refresh halaman)
                if (input.value !== '') {
                    input.parentElement.classList.add('focused');
                }
            });
            
            // Auto-dismiss alerts setelah 5 detik
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Mencegah scroll pada body
            document.body.style.overflow = 'hidden';
            
            // Fokus otomatis pada input username
            const usernameInput = document.getElementById('nama');
            if (usernameInput) {
                setTimeout(() => {
                    usernameInput.focus();
                }, 400);
            }
        });
        
        // Handle resize untuk menjaga tinggi tetap 100vh
        function adjustHeight() {
            const vh = window.innerHeight * 0.01;
            document.documentElement.style.setProperty('--vh', `${vh}px`);
        }
        
        window.addEventListener('resize', adjustHeight);
        window.addEventListener('orientationchange', adjustHeight);
        adjustHeight(); // Panggil sekali saat load
    </script>
</body>
</html>