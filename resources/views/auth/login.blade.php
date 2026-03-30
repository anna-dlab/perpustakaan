<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }
        .auth-header {
            background: linear-gradient(135deg, #0f3460, #16213e);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .auth-header i { font-size: 48px; margin-bottom: 10px; }
        .auth-body { padding: 30px; }
        .btn-auth {
            background: linear-gradient(135deg, #0f3460, #16213e);
            color: white;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
        }
        .btn-auth:hover { opacity: 0.9; color: white; }
        .form-control:focus, .form-select:focus {
            border-color: #0f3460;
            box-shadow: 0 0 0 0.2rem rgba(15,52,96,0.25);
        }
        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }
        .role-admin { background: #fee2e2; color: #dc2626; }
        .role-petugas { background: #fef3c7; color: #d97706; }
        .role-user { background: #d1fae5; color: #059669; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-header">
        <i class="fas fa-book-open"></i>
        <h4 class="mb-1">Perpustakaan Digital</h4>
        <small class="opacity-75">Silakan login untuk melanjutkan</small>
    </div>
    <div class="auth-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Pilih Role --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Login Sebagai</label>
                <select name="role" id="roleSelect" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            {{-- Username --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="Username" class="form-control"
                           placeholder="Masukkan username"
                           value="{{ old('Username') }}" required>
                </div>
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="Password" class="form-control"
                           placeholder="Masukkan password" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-auth">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>

            <hr>
            <p class="text-center mb-0 small">Belum punya akun?
                <a href="{{ route('user.register') }}" class="text-decoration-none fw-bold">Daftar disini</a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

function togglePassword() {
    const input = document.querySelector('input[name="Password"]');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
