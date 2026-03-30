@extends('layouts.user')
@section('title', 'Beri Ulasan')
@section('page-title', 'Beri Ulasan Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-star me-2 text-warning"></i>Form Ulasan Buku
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('user.ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="BukuID" value="{{ $peminjaman->buku->BukuID }}">

                    {{-- Info Buku --}}
                    <div class="bg-light rounded p-3 mb-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-book me-2"></i>Informasi Buku</h6>
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center">
                                @if($peminjaman->buku->Cover)
                                    <img src="{{ asset('storage/'.$peminjaman->buku->Cover) }}"
                                         style="max-height:100px;border-radius:8px;">
                                @else
                                    <div style="height:100px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-book fa-2x text-white"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <p class="mb-1"><strong>{{ $peminjaman->buku->Judul }}</strong></p>
                                <p class="mb-1 text-muted">{{ $peminjaman->buku->Penulis }}</p>
                                <p class="mb-0 text-muted">{{ $peminjaman->buku->Penerbit }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Rating --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">Rating <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2" id="starRating">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star fa-2x text-muted" 
                               style="cursor:pointer;" 
                               data-rating="{{ $i }}"
                               onclick="setRating({{ $i }})"></i>
                            @endfor
                        </div>
                        <input type="hidden" name="Rating" id="ratingInput" required>
                        <small class="text-muted" id="ratingLabel">Klik bintang untuk memberi rating</small>
                    </div>

                    {{-- Ulasan --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                        <textarea name="Ulasan" class="form-control" rows="5"
                                  placeholder="Tulis ulasanmu tentang buku ini... (min. 10 karakter)"
                                  required minlength="10">{{ old('Ulasan') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-paper-plane me-1"></i>Kirim Ulasan
                        </button>
                        <a href="{{ route('user.pengembalian.riwayat') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const labels = ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Bagus', 'Sangat Bagus'];

function setRating(rating) {
    document.getElementById('ratingInput').value = rating;
    document.getElementById('ratingLabel').textContent = labels[rating];
    
    const stars = document.querySelectorAll('#starRating .fa-star');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-muted');
            star.classList.add('text-warning');
        } else {
            star.classList.remove('text-warning');
            star.classList.add('text-muted');
        }
    });
}

// Hover effect
document.querySelectorAll('#starRating .fa-star').forEach((star, index) => {
    star.addEventListener('mouseover', () => {
        document.querySelectorAll('#starRating .fa-star').forEach((s, i) => {
            s.classList.toggle('text-warning', i <= index);
            s.classList.toggle('text-muted', i > index);
        });
    });

    star.addEventListener('mouseout', () => {
        const current = parseInt(document.getElementById('ratingInput').value) || 0;
        document.querySelectorAll('#starRating .fa-star').forEach((s, i) => {
            s.classList.toggle('text-warning', i < current);
            s.classList.toggle('text-muted', i >= current);
        });
    });
});
</script>
@endsection