<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SITARIS</title>
    
    <link rel="icon" href="{{ asset('assets/img/logositaris.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Memastikan latar belakang abu-abu terang seragam dengan dashboard */
        body {
            background-color: #f8f9fa !important;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .text-slate { color: #334155; }
        .tracking-wide { letter-spacing: 0.05em; }
        .tracking-wider { letter-spacing: 0.1em; }
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 15px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="card border border-secondary border-opacity-25 rounded-3 bg-white p-4 p-sm-5">
            <div class="text-center mb-5">
                <img src="{{ asset('assets/img/logositaris.png') }}" alt="Logo SITARIS" width="60" class="mb-3" onerror="this.style.display='none'">
                
                <h3 class="text-success fw-bolder tracking-wide mb-1">SITARIS</h3>
                <p class="text-muted small mb-0">Sistem Informasi Inventaris</p>
                <p class="text-muted small"></p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger border-danger border-opacity-25 bg-danger bg-opacity-10 text-danger rounded-2 text-center py-2 mb-4">
                    <small class="fw-medium">{{ session('error') }}</small>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success border-success border-opacity-25 bg-success bg-opacity-10 text-success rounded-2 text-center py-2 mb-4">
                    <small class="fw-medium">{{ session('success') }}</small>
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">ALAMAT EMAIL</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-1 fs-6" placeholder="Masukkan email administrator" required>
                </div>
                <div class="mb-5">
                    <label class="form-label text-muted fw-bold tracking-wider" style="font-size: 0.75rem;">KATA SANDI</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-1 fs-6" placeholder="Masukkan kata sandi" required>
                </div>
                <button type="submit" class="btn btn-success btn-lg w-100 rounded-1 fw-bold tracking-wide fs-6">Masuk ke Sistem</button>
            </form>
        </div>
        
        <div class="text-center mt-4">
            <small class="text-muted fw-medium">&copy; {{ date('Y') }} Tugas Layanan Web.</small>
        </div>
    </div>

</body>
</html>