<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Manajemen Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #e83e8c;
            --light-pink: #f8d7da;
            --dark-pink: #d63384;
            --pink-gradient: linear-gradient(135deg, #e83e8c 0%, #ff6b9d 100%);
        }
        
        body {
            background-color: #fff5f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(232, 62, 140, 0.1);
            padding: 30px;
            margin-top: 30px;
            margin-bottom: 50px;
        }
        
        h1 {
            color: var(--dark-pink);
            font-weight: bold;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--light-pink);
            margin-bottom: 30px;
        }
        
        .table thead {
            background: var(--pink-gradient) !important;
            color: white;
        }
        
        .table thead th {
            border: none;
            padding: 15px;
        }
        
        .table tbody tr:hover {
            background-color: #fff5f9;
            transition: background-color 0.3s;
        }
        
        .judul-buku {
            color: var(--dark-pink);
            font-weight: 500;
        }
        
        .btn-primary {
            background: var(--pink-gradient);
            border: none;
            padding: 10px 25px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background: var(--dark-pink);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(232, 62, 140, 0.3);
        }
        
        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #212529;
        }
        
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }
        
        .card-form {
            border: 2px solid var(--light-pink);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .card-header {
            background: var(--pink-gradient) !important;
            color: white !important;
            padding: 15px;
        }
        
        .header-form-title {
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .form-label-pink {
            color: var(--dark-pink);
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-control:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(232, 62, 140, 0.25);
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        
        .text-muted {
            color: #e83e8c !important;
            opacity: 0.7;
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
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <h1 class="text-center"><i class="fas fa-book-open me-2"></i>Daftar Koleksi Buku</h1>

        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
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

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th width="50px">No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th class="text-center">Tahun</th>
                        <th width="180px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="judul-buku">{{ $item->judul }}</td>
                        <td>{{ $item->pengarang }}</td>
                        <td class="text-center">{{ $item->tahun_terbit }}</td>
                        <td class="text-center">
                            <a href="{{ route('buku.edit', ['id' => $item->id]) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('buku.delete', ['id' => $item->id]) }}" method="post" class="d-inline">
                                @csrf @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus Buku ini Sayang?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card card-form mt-5">
            <div class="card-header {{ isset($bukuDetail) ? 'bg-warning text-dark' : 'bg-dark text-white' }}">
                <h5 class="card-title mb-0 py-1 text-center header-form-title">
                    {{ isset($bukuDetail) ? '📝 Mode Edit Data' : '➕ Tambah Koleksi Baru' }}
                </h5>
            </div>
            <div class="card-body p-4 bg-white rounded-bottom">
                <form action="{{ isset($bukuDetail) ? route('buku.update', ['id' => $bukuDetail->id]) : route('buku.store') }}" method="post">
                    @csrf
                    @if (isset($bukuDetail)) @method('put') @endif

                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label class="form-label form-label-pink">Judul Buku</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" name="judul" value="{{ old('judul', $bukuDetail->judul ?? '') }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label form-label-pink">Pengarang</label>
                            <input type="text" class="form-control @error('pengarang') is-invalid @enderror" name="pengarang" value="{{ old('pengarang', $bukuDetail->pengarang ?? '') }}" required>
                            @error('pengarang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label form-label-pink">Tahun Terbit</label>
                            <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" name="tahun_terbit" value="{{ old('tahun_terbit', $bukuDetail->tahun_terbit ?? '') }}" required>
                            @error('tahun_terbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-2">
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>