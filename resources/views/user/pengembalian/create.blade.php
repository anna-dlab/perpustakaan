@extends('layouts.user')
@section('title', 'Ajukan Pengembalian')
@section('page-title', 'Ajukan Pengembalian')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-undo me-2 text-primary"></i>Form Pengembalian Buku
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form id="formPengembalian" action="{{ route('user.pengembalian.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="PeminjamanID" value="{{ $peminjaman->PeminjamanID }}">

                    {{-- Info Buku --}}
                    <div class="bg-light rounded p-3 mb-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-book me-2"></i>Informasi Buku</h6>
                        <p class="mb-1"><strong>Judul:</strong> {{ $peminjaman->buku->Judul }}</p>
                        <p class="mb-1"><strong>Penulis:</strong> {{ $peminjaman->buku->Penulis }}</p>
                        <p class="mb-1"><strong>Tgl Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->TanggalPeminjaman)->format('d/m/Y') }}</p>
                        <p class="mb-0"><strong>Tgl Harus Kembali:</strong>
                            <span class="text-danger fw-bold">
                                {{ \Carbon\Carbon::parse($peminjaman->TanggalPengembalian)->format('d/m/Y') }}
                            </span>
                        </p>
                    </div>

                    {{-- Tanggal Kembali --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Pengembalian <span class="text-danger">*</span></label>
                        <input type="date" name="TanggalKembali" class="form-control"
                               value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="Keterangan" class="form-control" rows="3"
                                  placeholder="Kondisi buku, dll (opsional)"></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-warning" onclick="showUlasanModal()">
                            <i class="fas fa-paper-plane me-1"></i>Ajukan Pengembalian
                        </button>
                        <a href="{{ route('user.peminjaman.riwayat') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Ulasan --}}
<div class="modal fade" id="modalUlasan" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-star me-2 text-warning"></i>Beri Ulasan Buku</h5>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Bagaimana pendapatmu tentang <strong>{{ $peminjaman->buku->Judul }}</strong>?</p>

                {{-- Rating --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Rating</label>
                    <div class="d-flex gap-2 fs-3" id="starContainer">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-muted star-btn" data-value="{{ $i }}"
                               style="cursor:pointer;" onclick="setRating({{ $i }})"></i>
                        @endfor
                    </div>
                    <input type="hidden" id="ratingValue" value="0">
                </div>

                {{-- Ulasan --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Ulasan</label>
                    <textarea id="ulasanText" class="form-control" rows="3"
                              placeholder="Tulis ulasanmu..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="skipUlasan()">
                    Lewati
                </button>
                <button type="button" class="btn btn-warning" onclick="submitDenganUlasan()">
                    <i class="fas fa-paper-plane me-1"></i>Kirim
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Form Ulasan (hidden) --}}
<form id="formUlasan" action="{{ route('user.ulasan.store') }}" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="PeminjamanID" value="{{ $peminjaman->PeminjamanID }}">
    <input type="hidden" name="BukuID" value="{{ $peminjaman->BukuID }}">
    <input type="hidden" id="inputRating" name="Rating" value="0">
    <input type="hidden" id="inputUlasan" name="Ulasan" value="">
</form>
@endsection

@section('scripts')
<script>
    function showUlasanModal() {
        const modal = new bootstrap.Modal(document.getElementById('modalUlasan'));
        modal.show();
    }

    function setRating(val) {
        document.getElementById('ratingValue').value = val;
        document.querySelectorAll('.star-btn').forEach((star, i) => {
            star.classList.toggle('text-warning', i < val);
            star.classList.toggle('text-muted', i >= val);
        });
    }

    function skipUlasan() {
        document.getElementById('formPengembalian').submit();
    }

    function submitDenganUlasan() {
        const rating = document.getElementById('ratingValue').value;
        const ulasan = document.getElementById('ulasanText').value;

        if (rating == 0) {
            alert('Pilih rating dulu!');
            return;
        }
        if (ulasan.trim() == '') {
            alert('Tulis ulasan dulu!');
            return;
        }

        document.getElementById('inputRating').value = rating;
        document.getElementById('inputUlasan').value = ulasan;

        // Submit ulasan dulu, lalu pengembalian
        document.getElementById('formUlasan').submit();
    }
</script>
@endsection
