@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')
@section('user-name', Auth::guard('admin')->user()->NamaLengkap)
@section('logout-route', route('logout'))
@section('sidebar-menu')
    <div class="sidebar-heading">Main Menu</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="fas fa-th-large"></i> Dashboard
    </a>
    <div class="sidebar-heading">Manajemen</div>
    <a href="{{ route('admin.buku.index') }}" class="nav-link active">
        <i class="fas fa-book"></i> Data Buku
    </a>
    <a href="{{ route('admin.kategori.index') }}"  class="nav-link">
        <i class="fas fa-tags"></i> Kategori Buku
    </a>
    <a href="{{ route('admin.user.index') }}" class="nav-link">
        <i class="fas fa-users"></i> Data User
    </a>
    <a href="{{ route('admin.petugas.index') }}" class="nav-link">
        <i class="fas fa-user-tie"></i> Data Petugas
    </a>
    <div class="sidebar-heading">Transaksi</div>
    <a href="{{ route('admin.peminjaman.index') }}" class="nav-link">
        <i class="fas fa-hand-holding-heart"></i> Peminjaman
    </a>
    <a href="{{ route('admin.pengembalian.index') }}" class="nav-link">
        <i class="fas fa-undo"></i> Pengembalian
    </a>
    <a href="{{ route('admin.ulasan.index') }}" class="nav-link">
        <i class="fas fa-star"></i> Ulasan Buku
    </a>
    <div class="sidebar-heading">Laporan</div>
    <a href="{{ route('admin.laporan.index') }}" class="nav-link">
        <i class="fas fa-chart-bar"></i> Laporan
    </a>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-header p-3">
        <i class="fas fa-hand-holding-heart me-2 text-primary"></i>
        Daftar Peminjaman — Menunggu Konfirmasi
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Nama User</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $i => $p)
                    <tr>
                        <td class="ps-3">{{ $peminjaman->firstItem() + $i }}</td>
                        <td>
                            <strong>{{ $p->user->NamaLengkap }}</strong><br>
                            <small class="text-muted">{{ $p->user->Username }}</small>
                            <small class="text-muted">{{ $p->user->Kelas }}</small>
                        </td>
                        <td>
                            <strong>{{ $p->buku->Judul }}</strong><br>
                            <small class="text-muted">{{ $p->buku->Penulis }}</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->TanggalPengembalian)->format('d/m/Y') }}</td>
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
                        <td>
                            @if($p->StatusPeminjaman == 'Menunggu')
                            <form action="{{ route('admin.peminjaman.terima', $p->PeminjamanID) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Terima peminjaman ini?')">
                                @csrf
                                <button class="btn btn-success btn-sm">
                                    <i class="fas fa-check me-1"></i>Terima
                                </button>
                            </form>
                            <form action="{{ route('admin.peminjaman.tolak', $p->PeminjamanID) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Tolak peminjaman ini?')">
                                @csrf
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-times me-1"></i>Tolak
                                </button>
                            </form>
                            @else
                                <span class="text-muted small">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Tidak ada peminjaman
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $peminjaman->links() }}</div>
    </div>
</div>
@endsection