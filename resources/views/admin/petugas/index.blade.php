@extends('layouts.app')
@section('title', 'Data Petugas')
@section('page-title', 'Data Petugas')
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

<div class="row">
    {{-- Form Tambah Petugas --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-plus me-2 text-primary"></i>Tambah Petugas
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form action="{{ route('admin.petugas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="NamaLengkap" class="form-control" 
                               value="{{ old('NamaLengkap') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="Username" class="form-control" 
                               value="{{ old('Username') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="Email" class="form-control" 
                               value="{{ old('Email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Telp</label>
                        <input type="text" name="NoTelp" class="form-control" 
                               value="{{ old('NoTelp') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="Password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Tabel Petugas --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-user-tie me-2 text-primary"></i>Daftar Petugas
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($petugas as $i => $p)
                        <tr>
                            <td class="ps-3">{{ $petugas->firstItem() + $i }}</td>
                            <td>{{ $p->NamaLengkap }}</td>
                            <td>{{ $p->Username }}</td>
                            <td>{{ $p->Email }}</td>
                            <td>{{ $p->NoTelp ?? '-' }}</td>
                            <td>
                                <form action="{{ route('admin.petugas.destroy', $p->PetugasID) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus petugas ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data petugas
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-3">{{ $petugas->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
