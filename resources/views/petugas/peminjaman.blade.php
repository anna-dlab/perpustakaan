@extends('layouts.app')
@section('title', 'Peminjaman')
@section('page-title', 'Data Peminjaman')
@section('user-name', Auth::guard('petugas')->user()->NamaLengkap)
@section('logout-route', route('logout'))

@section('sidebar-menu')
    <div class="sidebar-heading">Menu</div>
    <a href="{{ route('petugas.dashboard') }}" class="nav-link">
        <i class="fas fa-th-large"></i> Dashboard
    </a>
    <div class="sidebar-heading">Transaksi</div>
    <a href="{{ route('petugas.peminjaman.index') }}" class="nav-link active">
        <i class="fas fa-hand-holding-heart"></i> Peminjaman
    </a>
    <a href="{{ route('petugas.pengembalian.index') }}" class="nav-link">
        <i class="fas fa-undo"></i> Pengembalian
    </a>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-header p-3">
        <i class="fas fa-hand-holding-heart me-2 text-primary"></i>Daftar Peminjaman
    </div>
    <div class="card-body p-0">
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
                    <td>{{ $p->user->NamaLengkap }}</td>
                    <td>{{ $p->buku->Judul }}</td>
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
                        <form action="{{ route('petugas.peminjaman.terima', $p->PeminjamanID) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Terima peminjaman ini?')">
                            @csrf
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        <form action="{{ route('petugas.peminjaman.tolak', $p->PeminjamanID) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Tolak peminjaman ini?')">
                            @csrf
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $peminjaman->links() }}</div>
    </div>
</div>
@endsection