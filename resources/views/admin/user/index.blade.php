@extends('layouts.app')
@section('title', 'Data User')
@section('page-title', 'Data User')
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
    <a href="{{ route('admin.user.index') }}" class="nav-link active">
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

<div class="card">
    <div class="card-header p-3">
        <i class="fas fa-users me-2 text-primary"></i>Daftar User Terdaftar
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Kelas</th>
                    <th>Tgl Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td class="ps-3">{{ $users->firstItem() + $i }}</td>
                    <td>{{ $u->NamaLengkap }}</td>
                    <td>{{ $u->Username }}</td>
                    <td>{{ $u->Email }}</td>
                    <td>{{ $u->Kelas ?? '-' }}</td>
                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <form action="{{ route('admin.user.destroy', $u->UserID) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada user terdaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $users->links() }}</div>
    </div>
</div>
@endsection