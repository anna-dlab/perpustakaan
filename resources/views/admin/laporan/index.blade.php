php
@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('user-name', Auth::guard('admin')->user()->NamaLengkap)
@section('logout-route', route('logout'))

@section('sidebar-menu')
    <div class="sidebar-heading">Main Menu</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="fas fa-th-large"></i> Dashboard
    </a>
    <div class="sidebar-heading">Manajemen</div>
    <a href="{{ route('admin.buku.index') }}" class="nav-link">
        <i class="fas fa-book"></i> Data Buku
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="nav-link">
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
    <a href="{{ route('admin.peminjaman.riwayat') }}" class="nav-link">
        <i class="fas fa-history"></i> Riwayat Peminjaman
    </a>
    <a href="{{ route('admin.pengembalian.index') }}" class="nav-link">
        <i class="fas fa-undo"></i> Pengembalian
    </a>
    <a href="{{ route('admin.ulasan.index') }}" class="nav-link">
        <i class="fas fa-star"></i> Ulasan Buku
    </a>
    <div class="sidebar-heading">Laporan</div>
    <a href="{{ route('admin.laporan.index') }}" class="nav-link active">
        <i class="fas fa-chart-bar"></i> Laporan
    </a>
@endsection

@section('content')

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.laporan.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Bulan</label>
                    <select name="bulan" class="form-select">
                        @foreach(['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $val => $label)
                            <option value="{{ $val }}" {{ $bulan == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tahun</label>
                    <select name="tahun" class="form-select">
                        @for($y = date('Y'); $y >= date('Y')-3; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-color: #4361ee;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1 small">Total Peminjaman</p>
                    <h3 class="fw-bold mb-0">{{ $totalPeminjaman }}</h3>
                </div>
                <div class="icon" style="background: #4361ee;">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-color: #ff9f1c;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1 small">Sedang Dipinjam</p>
                    <h3 class="fw-bold mb-0">{{ $totalDipinjam }}</h3>
                </div>
                <div class="icon" style="background: #ff9f1c;">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-color: #2ec4b6;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1 small">Dikembalikan</p>
                    <h3 class="fw-bold mb-0">{{ $totalDikembalikan }}</h3>
                </div>
                <div class="icon" style="background: #2ec4b6;">
                    <i class="fas fa-undo"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Tabel Peminjaman --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-list me-2 text-primary"></i>Laporan Peminjaman
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">No</th>
                                <th>User</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman as $i => $p)
                            <tr>
                                <td class="ps-3">{{ $i + 1 }}</td>
                                <td>{{ $p->user->NamaLengkap }}</td>
                                <td>{{ Str::limit($p->buku->Judul, 30) }}</td>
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
                                    Tidak ada data peminjaman bulan ini
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Buku Populer --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-fire me-2 text-danger"></i>Buku Paling Populer
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Judul</th>
                            <th>Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bukuPopuler as $b)
                        <tr>
                            <td class="ps-3">{{ Str::limit($b->Judul, 25) }}</td>
                            <td><span class="badge bg-primary">{{ $b->peminjaman_count }}x</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center py-3 text-muted">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
