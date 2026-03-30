@extends('layouts.user')
@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')
<div class="card">
    <div class="card-header p-3">
        <i class="fas fa-history me-2 text-primary"></i>Riwayat Peminjaman Saya
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">No</th>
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
                        <a href="{{ route('user.peminjaman.bukti', $p->PeminjamanID) }}"
                           class="btn btn-info btn-sm text-white">
                            <i class="fas fa-receipt"></i>
                        </a>
                        @if($p->StatusPeminjaman == 'Dipinjam')
                     <a href="{{ route('user.pengembalian.create', $p->PeminjamanID) }}"
                    class="btn btn-warning btn-sm">
                    <i class="fas fa-undo me-1"></i>Ajukan Kembali
                       </a>
                    @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        Belum ada riwayat peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-3">{{ $peminjaman->links() }}</div>
    </div>
</div>
@endsection