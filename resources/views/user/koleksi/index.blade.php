@extends('layouts.user')
@section('title', 'Koleksi Pribadi')
@section('page-title', 'Koleksi Pribadi')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3">
    @forelse($koleksi as $k)
    <div class="col-md-4">
        <div class="card buku-card h-100">
            @if($k->buku->Cover)
                <img src="{{ asset('storage/'.$k->buku->Cover) }}" class="buku-cover">
            @else
                <div class="buku-cover-placeholder">
                    <i class="fas fa-book fa-3x text-white"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="fw-bold mb-1">{{ $k->buku->Judul }}</h6>
                <p class="text-muted small mb-2">{{ $k->buku->Penulis }}</p>
                @foreach($k->buku->kategoris as $kat)
                    <span class="badge bg-primary me-1">{{ $kat->NamaKategori }}</span>
                @endforeach
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <div class="d-flex gap-2">
                    <a href="{{ route('user.buku.detail', $k->buku->BukuID) }}"
                       class="btn btn-outline-primary btn-sm flex-fill">
                        <i class="fas fa-eye me-1"></i>Detail
                    </a>
                    <form action="{{ route('user.koleksi.destroy', $k->buku->BukuID) }}"
                          method="POST" class="flex-fill"
                          onsubmit="return confirm('Hapus dari koleksi?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                <i class="fas fa-bookmark fa-3x mb-3 d-block"></i>
                Belum ada buku di koleksi pribadi
                <br>
                <a href="{{ route('user.dashboard') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-search me-1"></i>Cari Buku
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>
<div class="mt-3">{{ $koleksi->links() }}</div>
@endsection