php
@extends('layouts.user')
@section('title', $buku->Judul)
@section('page-title', 'Detail Buku')

@section('content')
<div class="row g-4">
    {{-- Cover & Info --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center p-4">
                @if($buku->Cover)
                    <img src="{{ asset('storage/'.$buku->Cover) }}"
                         class="img-fluid rounded mb-3" style="max-height:300px;">
                @else
                    <div style="height:280px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:8px;display:flex;align-items:center;justify-content:center;" class="mb-3">
                        <i class="fas fa-book fa-5x text-white"></i>
                    </div>
                @endif

                {{-- Rating --}}
                @php
                    $avgRating = $buku->ulasanBuku->avg('Rating') ?? 0;
                    $totalUlasan = $buku->ulasanBuku->count();
                @endphp
                <div class="mb-2">
                    @for($r = 1; $r <= 5; $r++)
                        <i class="fas fa-star {{ $r <= round($avgRating) ? 'text-warning' : 'text-muted' }}"></i>
                    @endfor
                    <small class="text-muted">({{ $totalUlasan }} ulasan)</small>
                </div>

                {{-- Stok --}}
                @if($buku->Stok > 0)
                    <span class="badge bg-success mb-3">Tersedia ({{ $buku->Stok }} buku)</span>
                @else
                    <span class="badge bg-danger mb-3">Stok Habis</span>
                @endif

                {{-- Tombol Pinjam --}}
                @if($sudahPinjam)
                    <div class="alert alert-warning small">Kamu sedang meminjam buku ini</div>
                @elseif($buku->Stok > 0)
                    <a href="{{ route('user.peminjaman.create', $buku->BukuID) }}"
                       class="btn btn-primary w-100">
                        <i class="fas fa-hand-holding-heart me-1"></i>Pinjam Buku
                    </a>
                @else
                    <button class="btn btn-secondary w-100" disabled>Stok Habis</button>
                @endif

                {{-- Tombol Koleksi --}}
                @php
                    $diKoleksi = \App\Models\KoleksiPribadi::where('UserID', Auth::guard('web')->user()->UserID)
                        ->where('BukuID', $buku->BukuID)->first();
                @endphp

                @if($diKoleksi)
                    <form action="{{ route('user.koleksi.destroy', $buku->BukuID) }}" method="POST" class="mt-2">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger w-100">
                            <i class="fas fa-bookmark me-1"></i>Hapus dari Koleksi
                        </button>
                    </form>
                @else
                    <form action="{{ route('user.koleksi.store', $buku->BukuID) }}" method="POST" class="mt-2">
                        @csrf
                        <button class="btn btn-outline-warning w-100">
                            <i class="fas fa-bookmark me-1"></i>Simpan ke Koleksi
                        </button>
                    </form>
                @endif

                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Detail --}}
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header p-3">
                <i class="fas fa-info-circle me-2 text-primary"></i>Informasi Buku
            </div>
            <div class="card-body">
                <h4 class="fw-bold mb-1">{{ $buku->Judul }}</h4>
                <p class="text-muted mb-3">{{ $buku->Penulis }}</p>
                <table class="table table-borderless table-sm">
                    <tr>
                        <td width="140" class="text-muted">Penerbit</td>
                        <td>: {{ $buku->Penerbit }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tahun Terbit</td>
                        <td>: {{ $buku->TahunTerbit }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori</td>
                        <td>:
                            @foreach($buku->kategoris as $k)
                                <span class="badge bg-primary">{{ $k->NamaKategori }}</span>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Stok</td>
                        <td>: {{ $buku->Stok }}</td>
                    </tr>
                </table>

                <hr>
                <h6 class="fw-bold">Sinopsis</h6>
                <p class="text-muted">{{ $buku->Sinopsis ?? 'Tidak ada sinopsis.' }}</p>
            </div>
        </div>

        {{-- Ulasan --}}
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-star me-2 text-warning"></i>Ulasan Pembaca
            </div>
            <div class="card-body">
                @forelse($buku->ulasanBuku as $u)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $u->user->NamaLengkap }}</strong>
                        <small class="text-muted">{{ $u->created_at->format('d/m/Y') }}</small>
                    </div>
                    <div class="mb-1">
                        @for($r = 1; $r <= 5; $r++)
                            <i class="fas fa-star {{ $r <= $u->Rating ? 'text-warning' : 'text-muted' }} small"></i>
                        @endfor
                    </div>
                    <p class="mb-0 text-muted small">{{ $u->Ulasan }}</p>
                </div>
                @empty
                <p class="text-muted text-center">Belum ada ulasan untuk buku ini</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
