<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Perpustakaan Digital</title>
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
        .topbar h6 { margin: 0; font-weight: 700; }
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
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-book-open"></i>
        <h5>Perpustakaan</h5>
        <small class="opacity-75">Panel Petugas</small>
    </div>
    <nav class="mt-3">
        <div class="sidebar-heading">Menu</div>
        <a href="{{ route('petugas.dashboard') }}" class="nav-link active">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <div class="sidebar-heading">Transaksi</div>
        <a href="{{ route('petugas.peminjaman.index') }}" class="nav-link">
            <i class="fas fa-hand-holding-heart"></i> Peminjaman
        </a>
        <a href="{{ route('petugas.pengembalian.index') }}" class="nav-link">
            <i class="fas fa-undo"></i> Pengembalian
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <h6><i class="fas fa-th-large me-2 text-primary"></i>Dashboard Petugas</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">
                <i class="fas fa-user-circle me-1"></i>
                {{ Auth::guard('petugas')->user()->NamaLengkap }}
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
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card" style="border-color: #ff9f1c;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 small">Menunggu Konfirmasi</p>
                            <h3 class="fw-bold mb-0">{{ $menungguKonfirmasi }}</h3>
                        </div>
                        <div class="icon" style="background: #ff9f1c;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="border-color: #4361ee;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 small">Sedang Dipinjam</p>
                            <h3 class="fw-bold mb-0">{{ $sedangDipinjam }}</h3>
                        </div>
                        <div class="icon" style="background: #4361ee;">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="border-color: #2ec4b6;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 small">Menunggu Pengembalian</p>
                            <h3 class="fw-bold mb-0">{{ $menungguPengembalian }}</h3>
                        </div>
                        <div class="icon" style="background: #2ec4b6;">
                            <i class="fas fa-undo"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Peminjaman Terbaru --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center p-3">
                <span><i class="fas fa-list me-2 text-primary"></i>Peminjaman Terbaru</span>
                <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-sm btn-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama User</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamanTerbaru as $i => $p)
                        <tr>
                            <td class="ps-3">{{ $i + 1 }}</td>
                            <td>{{ $p->user->NamaLengkap }}</td>
                            <td>{{ $p->buku->Judul }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->format('d/m/Y') }}</td>
                            <td>
                                @if($p->StatusPeminjaman == 'Menunggu')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($p->StatusPeminjaman == 'Dipinjam')
                                    <span class="badge bg-primary">Dipinjam</span>
                                @elseif($p->StatusPeminjaman == 'Dikembalikan')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data peminjaman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>