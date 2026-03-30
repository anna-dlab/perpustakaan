<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0f3460 0%, #16213e 100%);
            width: 260px;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: white;
            text-align: center;
        }
        .sidebar-brand i { font-size: 32px; color: #e94560; }
        .sidebar-brand h5 { margin: 8px 0 0; font-weight: 700; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
            font-size: 14px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }
        .sidebar .nav-link i { width: 20px; margin-right: 8px; }
        .sidebar-heading {
            color: rgba(255,255,255,0.4);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 15px 20px 5px;
            text-transform: uppercase;
        }
        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h6 { margin: 0; font-weight: 700; color: #333; }
        .content-area { padding: 25px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .card-header { background: white; border-bottom: 1px solid #f0f0f0; font-weight: 700; border-radius: 12px 12px 0 0 !important; }
        .table th { background: #f8f9fa; font-weight: 600; font-size: 13px; }
        .buku-card { transition: transform 0.2s, box-shadow 0.2s; }
        .buku-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important; }
        .buku-cover {
            height: 200px;
            object-fit: cover;
            width: 100%;
            border-radius: 8px 8px 0 0;
        }
        .buku-cover-placeholder {
            height: 200px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px 8px 0 0;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-book-open"></i>
        <h5>Perpustakaan</h5>
        <small class="opacity-75">Digital Library</small>
    </div>
    <nav class="mt-3">
        <div class="sidebar-heading">Menu</div>
         <a href="{{ route('user.dashboard') }}" class="nav-link">
        <i class="fas fa-th-large"></i> Beranda
        </a>
        <a href="{{ route('user.peminjaman.riwayat') }}" class="nav-link">
         <i class="fas fa-history"></i> Riwayat Peminjaman
        </a>
        <a href="{{ route('user.pengembalian.riwayat') }}" class="nav-link">
        <i class="fas fa-undo"></i> Riwayat Pengembalian
        </a>
        <a href="{{ route('user.koleksi.index') }}" class="nav-link">
        <i class="fas fa-bookmark"></i> Koleksi Pribadi
</a>
        </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <h6><i class="fas fa-th-large me-2 text-primary"></i>@yield('page-title')</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">
                <i class="fas fa-user-circle me-1"></i>
                {{ Auth::guard('web')->user()->NamaLengkap }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>
    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>