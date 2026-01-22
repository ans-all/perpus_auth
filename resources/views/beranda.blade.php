<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #e83e8c;
            --light-pink: #f8d7da;
            --dark-pink: #d63384;
        }
        
        body {
            background-color: #fff5f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Navbar yang lebih sederhana */
        .navbar {
            background-color: var(--primary-pink) !important;
            padding: 12px 0;
        }
        
        .navbar-brand, .nav-link {
            color: white !important;
        }
        
        .nav-link:hover {
            color: #ffe6f0 !important;
        }
        
        .nav-link.active {
            font-weight: bold;
        }
        
        /* Konten utama */
        main {
            flex: 1;
            padding: 40px 0;
        }
        
        .hero-section {
            background-color: white;
            border-radius: 15px;
            padding: 40px 20px;
            margin: 30px auto;
            max-width: 1000px;
            box-shadow: 0 5px 15px rgba(232, 62, 140, 0.1);
            text-align: center;
        }
        
        .welcome-text {
            color: var(--dark-pink);
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-pink {
            background-color: var(--primary-pink);
            border: none;
            color: white;
            padding: 10px 30px;
            font-size: 1rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-pink:hover {
            background-color: var(--dark-pink);
            color: white;
        }
        
        /* Fitur yang lebih sederhana */
        .features {
            margin-top: 40px;
        }
        
        .feature-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            height: 100%;
            border: 1px solid var(--light-pink);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary-pink);
            margin-bottom: 15px;
        }
        
        .feature-title {
            color: var(--dark-pink);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        /* Footer sederhana */
        footer {
            background-color: var(--primary-pink);
            color: white;
            padding: 20px 0;
            margin-top: auto;
            text-align: center;
        }
        
        .footer-text {
            margin: 0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navbar Sederhana -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/beranda">
                <i class="fas fa-book me-2"></i>Perpustakaan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="/beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/buku">Buku</a>
                    </li>
                    <li class="nav-item">
                        @if(!session('is_login'))
                        <a class="nav-link" href="/login"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
                        @else
                        <a class="nav-link" href="/logout"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main>
        <div class="container">
            <div class="hero-section">
                <h1 class="welcome-text">
                    Selamat Datang di Perpustakaan
                </h1>
                <p class="subtitle">
                    Temukan berbagai koleksi buku menarik untuk meningkatkan pengetahuan dan wawasan Anda.
                </p>
                <a href="/buku" class="btn-pink">
                    <i class="fas fa-book-open me-2"></i>Lihat Koleksi Buku
                </a>
            </div>

            <div class="features">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h3 class="feature-title">Koleksi Lengkap</h3>
                            <p>Buku dari berbagai genre tersedia untuk dibaca dan dipinjam.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3 class="feature-title">Komunitas</h3>
                            <p>Bergabung dengan komunitas pembaca yang aktif.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h3 class="feature-title">Akses 24/7</h3>
                            <p>Akses katalog buku online kapan saja.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Sederhana -->
    <footer>
        <div class="container">
            <p class="footer-text">
                Perpustakaan © 2024
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>