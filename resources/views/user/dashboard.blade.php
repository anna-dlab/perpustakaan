@extends('layouts.user')
@section('title', 'Beranda')
@section('page-title', 'Daftar Buku')

@section('content')
<!-- Search & Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('user.dashboard') }}">
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari judul atau penulis..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->KategoriID }}"
                                {{ request('kategori') == $kat->KategoriID ? 'selected' : '' }}>
                                {{ $kat->NamaKategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Buku -->
<div class="row g-3">
    @forelse($buku as $b)
    <div class="col-md-4">
        <div class="card buku-card h-100">
            @if($b->Cover)
                <img src="{{ asset('storage/'.$b->Cover) }}" class="buku-cover" alt="{{ $b->Judul }}">
            @else
                <div class="buku-cover-placeholder">
                    <i class="fas fa-book fa-3x text-white opacity-50"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="fw-bold mb-1">{{ $b->Judul }}</h6>
                <p class="text-muted small mb-1">
                    <i class="fas fa-user me-1"></i>{{ $b->Penulis }}
                </p>
                <p class="text-muted small mb-2">
                    <i class="fas fa-building me-1"></i>{{ $b->Penerbit }} ({{ $b->TahunTerbit }})
                </p>
                @foreach($b->kategoris as $kat)
                    <span class="badge bg-info text-dark me-1">{{ $kat->NamaKategori }}</span>
                @endforeach
                @if($b->Sinopsis)
                    <p class="text-muted small mt-2 mb-0">{{ Str::limit($b->Sinopsis, 80) }}</p>
                @endif
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge {{ $b->Stok > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                        Stok: {{ $b->Stok }}
                    </span>
                    @if($b->Stok > 0)
                    <a href="{{ route('user.buku.detail', $b->BukuID) }}"
                    class="btn btn-outline-primary btn-sm me-1">
                        <i class="fas fa-eye me-1"></i>Detail
                    </a>
                        <a href="{{ route('user.peminjaman.create', $b->BukuID) }}"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-hand-holding-heart me-1"></i>Pinjam
                        </a>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5 text-muted">
            <i class="fas fa-book fa-3x mb-3 d-block"></i>
            Tidak ada buku ditemukan
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $buku->links() }}</div>
@endsection