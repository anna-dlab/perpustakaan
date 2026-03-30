@extends('layouts.app')
@section('title', 'Data Buku')
@section('page-title', 'Data Buku')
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

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center p-3">
        <span><i class="fas fa-book me-2 text-primary"></i>Daftar Buku</span>
        <a href="{{ route('admin.buku.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Tambah Buku
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $i => $b)
                    <tr>
                        <td class="ps-3">{{ $buku->firstItem() + $i }}</td>
                        <td>
                            @if($b->Cover)
                                <img src="{{ asset('storage/'.$b->Cover) }}" width="45" height="60" 
                                     style="object-fit:cover; border-radius:4px;">
                            @else
                                <div style="width:45px;height:60px;background:#e9ecef;border-radius:4px;display:flex;align-items:center;justify-content:center;">
                                    <i class="fas fa-book text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $b->Judul }}</strong>
                            @if($b->Sinopsis)
                            <br><small class="text-muted">{{ Str::limit($b->Sinopsis, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $b->Penulis }}</td>
                        <td>{{ $b->Penerbit }}</td>
                        <td>{{ $b->TahunTerbit }}</td>
                        <td>
                            @foreach($b->kategoris as $kat)
                                <span class="badge bg-info text-dark">{{ $kat->NamaKategori }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge {{ $b->Stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $b->Stok }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.buku.edit', $b->BukuID) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.buku.destroy', $b->BukuID) }}" 
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="fas fa-book fa-2x mb-2 d-block"></i>
                            Belum ada data buku
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $buku->links() }}
        </div>
    </div>
</div>
@endsection