@extends('layouts.user')
@section('title', 'Bukti Peminjaman')
@section('page-title', 'Bukti Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        {{-- Alert sukses --}}
        <div class="alert alert-success d-flex align-items-center mb-4">
            <i class="fas fa-check-circle fa-2x me-3"></i>
            <div>
                <strong>Pengajuan Berhasil!</strong><br>
                Peminjaman kamu sedang menunggu konfirmasi admin.
            </div>
        </div>

        {{-- Bukti --}}
        <div class="card" id="buktiBukti">
            <div class="card-header p-3 text-center"
                 style="background: linear-gradient(135deg, #0f3460, #16213e); color: white;">
                <i class="fas fa-receipt fa-2x mb-2 d-block"></i>
                <h5 class="mb-0">Bukti Pengajuan Peminjaman</h5>
                <small>Perpustakaan Digital</small>
            </div>
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-6 text-muted">No. Peminjaman</div>
                    <div class="col-6 fw-bold">#{{ str_pad($peminjaman->PeminjamanID, 5, '0', STR_PAD_LEFT) }}</div>
                </div>
                <hr>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Nama Peminjam</div>
                    <div class="col-6">{{ $peminjaman->user->NamaLengkap }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Username</div>
                    <div class="col-6">{{ $peminjaman->user->Username }}</div>
                </div>
                <hr>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Judul Buku</div>
                    <div class="col-6 fw-bold">{{ $peminjaman->buku->Judul }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Penulis</div>
                    <div class="col-6">{{ $peminjaman->buku->Penulis }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Penerbit</div>
                    <div class="col-6">{{ $peminjaman->buku->Penerbit }}</div>
                </div>
                <hr>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Tgl Peminjaman</div>
                    <div class="col-6">{{ \Carbon\Carbon::parse($peminjaman->TanggalPeminjaman)->format('d/m/Y') }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Tgl Pengembalian</div>
                    <div class="col-6">{{ \Carbon\Carbon::parse($peminjaman->TanggalPengembalian)->format('d/m/Y') }}</div>
                </div>
                <hr>
                <div class="row mb-2">
                    <div class="col-6 text-muted">Status</div>
                    <div class="col-6">
                        <span class="badge bg-warning">Menunggu Konfirmasi</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 text-muted">Tgl Pengajuan</div>
                    <div class="col-6">{{ $peminjaman->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button onclick="window.print()" class="btn btn-success">
                <i class="fas fa-print me-1"></i>Print Bukti
            </button>
            <a href="{{ route('user.peminjaman.riwayat') }}" class="btn btn-primary">
                <i class="fas fa-history me-1"></i>Lihat Riwayat
            </a>
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-home me-1"></i>Beranda
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
@media print {
    .sidebar, .topbar, .d-flex.gap-2, .alert { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .content-area { padding: 0 !important; }
}
</style>
@endsection