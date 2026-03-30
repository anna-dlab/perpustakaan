@extends('layouts.user')
@section('title', 'Riwayat Pengembalian')
@section('page-title', 'Riwayat Pengembalian')
@section('user-name', Auth::guard('web')->user()->NamaLengkap)
@section('logout-route', route('logout'))

@section('content')
<div class="card">
    <div class="card-header p-3">
        <i class="fas fa-undo me-2 text-primary"></i>Riwayat Pengembalian Saya
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">No</th>
                    <th>Judul Buku</th>
                    <th>Tgl Harus Kembali</th>
                    <th>Tgl Kembali Aktual</th>
                    <th>Denda</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalian as $i => $p)
                <tr>
                    <td class="ps-3">{{ $pengembalian->firstItem() + $i }}</td>
                    <td>
                        <strong>{{ $p->peminjaman->buku->Judul }}</strong><br>
                        <small class="text-muted">{{ $p->peminjaman->buku->Penulis }}</small>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($p->peminjaman->TanggalPengembalian)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->TanggalKembali)->format('d/m/Y') }}</td>
                    <td>
                        @if($p->Denda > 0)
                            <span class="text-danger fw-bold">Rp{{ number_format($p->Denda) }}</span>
                        @else
                            <span class="text-success">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $p->Keterangan ?? '-' }}</td>
                    <td>
                        @if($p->peminjaman->StatusPeminjaman == 'Menunggu Pengembalian')
                            <span class="badge bg-warning">Menunggu Konfirmasi</span>
                        @elseif($p->peminjaman->StatusPeminjaman == 'Dikembalikan')
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                    <td>
                        @if($p->peminjaman->StatusPeminjaman == 'Dikembalikan')
                            @php
                                $sudahUlasan = \App\Models\UlasanBuku::where('UserID', Auth::guard('web')->user()->UserID)
                                    ->where('BukuID', $p->peminjaman->BukuID)
                                    ->first();
                            @endphp
                            @if(!$sudahUlasan)
                                <a href="{{ route('user.ulasan.create', $p->peminjaman->PeminjamanID) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-star me-1"></i>Beri Ulasan
                                </a>
                            @else
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>Sudah Diulas
                                </span>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="fas fa-undo fa-2x mb-2 d-block"></i>
                        Belum ada riwayat pengembalian
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $pengembalian->links() }}</div>
    </div>
</div>
@endsection