<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - MBG Monitoring</title>
    <!-- Bootstrap & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container { 
            max-width: 420px; 
            width: 100%;
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05) !important;
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0049b8 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #0d6efd 0%, #0049b8 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-login:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }
        .btn-back {
            text-decoration: none;
            font-size: 0.9rem;
            color: #6c757d;
            transition: color 0.2s;
        }
        .btn-back:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body>

<div class="login-wrapper p-3">
    <div class="card login-container bg-white">
        <!-- Bagian Atas: Senada dengan Hero Welcome -->
        <div class="login-header">
            <div class="mb-2">
                <i class="bi bi-shield-check fs-1"></i>
            </div>
            <h3 class="fw-bold mb-1">MBG Monitoring</h3>
            <p class="mb-0 opacity-75" style="font-size: 0.9rem;">Panel Akses Admin - SMPN 1 Sumenep</p>
        </div>

        <!-- Bagian Form -->
        <div class="card-body p-4 p-sm-5">
            
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center rounded-3 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <!-- Input Username -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 10px 0 0 10px;">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="username" class="form-control border-start-0" required placeholder="Masukkan username" style="border-radius: 0 10px 10px 0;">
                    </div>
                </div>
                
                <!-- Input Password -->
                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 10px 0 0 10px;">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control border-start-0" required placeholder="Masukkan password" style="border-radius: 0 10px 10px 0;">
                    </div>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn btn-primary w-100 btn-login text-white shadow-sm mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke Dashboard
                </button>

                <!-- Tombol Kembali Ke Beranda -->
                <div class="text-center mt-4">
                    <a href="/" class="btn-back">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>