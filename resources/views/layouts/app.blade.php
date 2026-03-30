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
            height: 100vh;
            background: linear-gradient(180deg, #0f3460 0%, #16213e 100%);
            width: 260px;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            overflow-y: auto;
            scrollbar-width: none;
        }     
        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: white;
            text-align: center;
        }
        .sidebar-brand i { font-size: 32px; color: #e94560; }
        .sidebar-brand h5 { margin: 8px 0 0; font-weight: 700; }
        .sidebar-brand small { opacity: 0.7; font-size: 11px; }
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
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }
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
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border-left: 4px solid;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .icon {
            width: 50px; height: 50px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: white;
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .card-header { background: white; border-bottom: 1px solid #f0f0f0; font-weight: 700; border-radius: 12px 12px 0 0 !important; }
        .table th { background: #f8f9fa; font-weight: 600; font-size: 13px; }
        .badge { font-size: 11px; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-book-open"></i>
        <h5>Perpustakaan</h5>
        <small>Digital Library</small>
    </div>
    <nav class="mt-3">
        @yield('sidebar-menu')
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <h6><i class="fas fa-th-large me-2 text-primary"></i>@yield('page-title')</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">
                <i class="fas fa-user-circle me-1"></i>
                @yield('user-name')
            </span>
            <form method="POST" action="@yield('logout-route')">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>