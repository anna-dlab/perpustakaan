@extends('layouts.app')
@section('title', 'Pengembalian')
@section('page-title', 'Data Pengembalian')
@section('user-name', Auth::guard('petugas')->user()->NamaLengkap)
@section('logout-route', route('logout'))

@section('sidebar-menu')
    <div class="sidebar-heading">Menu</div>
    <a href="{{ route('petugas.dashboard') }}" class="nav-link">
        <i class="fas fa-th-large"></i> Dashboard
    </a>
    <div class="sidebar-heading">Transaksi</div>
    <a href="{{ route('petugas.peminjaman.index') }}" class="nav-link">
        <i class="fas fa-hand-holding-heart"></i> Peminjaman
    </a>
    <a href="{{ route('petugas.pengembalian.index') }}" class="nav-link active">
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

<div class="card">
    <div class="card-header p-3">
        <i class="fas fa-undo me-2 text-primary"></i>Daftar Pengembalian
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">No</th>
                    <th>Nama User</th>
                    <th>Judul Buku</th>
                    <th>Tgl Harus Kembali</th>
                    <th>Tgl Kembali Aktual</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalian as $i => $p)
                <tr>
                    <td class="ps-3">{{ $pengembalian->firstItem() + $i }}</td>
                    <td>{{ $p->peminjaman->user->NamaLengkap }}</td>
                    <td>{{ $p->peminjaman->buku->Judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->peminjaman->TanggalPengembalian)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->TanggalKembali)->format('d/m/Y') }}</td>
                    <td>
                        @if($p->Denda > 0)
                            <span class="text-danger fw-bold">Rp{{ number_format($p->Denda) }}</span>
                        @else
                            <span class="text-success">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->peminjaman->StatusPeminjaman == 'Menunggu Pengembalian')
                            <span class="badge bg-warning">Menunggu</span>
                        @elseif($p->peminjaman->StatusPeminjaman == 'Dikembalikan')
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                    <td>
                        @if($p->peminjaman->StatusPeminjaman == 'Menunggu Pengembalian')
                        <form action="{{ route('petugas.pengembalian.konfirmasi', $p->PengembalianID) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Konfirmasi pengembalian ini?')">
                            @csrf
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check me-1"></i>Konfirmasi
                            </button>
                        </form>
                        @else
                            <span class="text-muted small">Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $pengembalian->links() }}</div>
    </div>
</div>
@endsection