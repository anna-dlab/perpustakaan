php
@extends('layouts.user')
@section('title', 'Ajukan Peminjaman')
@section('page-title', 'Ajukan Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-hand-holding-heart me-2 text-primary"></i>Form Peminjaman Buku
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form id="formPeminjaman" action="{{ route('user.peminjaman.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">

                    {{-- Info Buku --}}
                    <div class="bg-light rounded p-3 mb-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-book me-2"></i>Informasi Buku</h6>
                        <div class="row">
                            <div class="col-md-4 text-center">
                                @if($buku->Cover)
                                    <img src="{{ asset('storage/'.$buku->Cover) }}"
                                         style="max-height:120px;border-radius:8px;">
                                @else
                                    <div style="height:120px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-book fa-2x text-white"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <p class="mb-1"><strong>Judul:</strong> {{ $buku->Judul }}</p>
                                <p class="mb-1"><strong>Penulis:</strong> {{ $buku->Penulis }}</p>
                                <p class="mb-1"><strong>Penerbit:</strong> {{ $buku->Penerbit }}</p>
                                <p class="mb-0"><strong>Tahun:</strong> {{ $buku->TahunTerbit }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Info Peminjam --}}
                    <div class="bg-light rounded p-3 mb-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-user me-2"></i>Informasi Peminjam</h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ Auth::guard('web')->user()->NamaLengkap }}</p>
                        <p class="mb-1"><strong>Username:</strong> {{ Auth::guard('web')->user()->Username }}</p>
                        <p class="mb-0"><strong>Kelas:</strong> {{ Auth::guard('web')->user()->Kelas ?? '-' }}</p>
                    </div>

                    {{-- Tanggal --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" name="TanggalPeminjaman" id="tglPinjam" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Kembali <span class="text-danger">*</span></label>
                            <input type="date" name="TanggalPengembalian" id="tglKembali" class="form-control" required>
                            <small class="text-muted">Maks. 7 hari dari tanggal pinjam</small>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary" onclick="showKonfirmasi()">
                            <i class="fas fa-paper-plane me-1"></i>Ajukan Peminjaman
                        </button>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi --}}
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2 text-primary"></i>Konfirmasi Peminjaman</h5>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Pastikan data berikut sudah benar:</p>
                <table class="table table-borderless table-sm">
                    <tr>
                        <td class="text-muted" width="140">Judul</td>
                        <td>: <strong>{{ $buku->Judul }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pengarang</td>
                        <td>: {{ $buku->Penulis }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tahun</td>
                        <td>: {{ $buku->TahunTerbit }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Peminjam</td>
                        <td>: {{ Auth::guard('web')->user()->NamaLengkap }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kelas</td>
                        <td>: {{ Auth::guard('web')->user()->Kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tgl Pinjam</td>
                        <td>: <span id="previewTglPinjam"></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tgl Kembali</td>
                        <td>: <span id="previewTglKembali"></span></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('formPeminjaman').submit()">
                    <i class="fas fa-paper-plane me-1"></i>Kirim
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Set tanggal otomatis
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    const todayStr = `${yyyy}-${mm}-${dd}`;

    const tglPinjam = document.getElementById('tglPinjam');
    tglPinjam.value = todayStr;
    tglPinjam.min = todayStr;
    tglPinjam.readOnly = true;

    const tglKembali = document.getElementById('tglKembali');
    const maxDate = new Date(today);
    maxDate.setDate(today.getDate() + 7);
    const maxStr = `${maxDate.getFullYear()}-${String(maxDate.getMonth()+1).padStart(2,'0')}-${String(maxDate.getDate()).padStart(2,'0')}`;

    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    const tomorrowStr = `${tomorrow.getFullYear()}-${String(tomorrow.getMonth()+1).padStart(2,'0')}-${String(tomorrow.getDate()).padStart(2,'0')}`;

    tglKembali.min = tomorrowStr;
    tglKembali.max = maxStr;

    function showKonfirmasi() {
        const tglP = document.getElementById('tglPinjam').value;
        const tglK = document.getElementById('tglKembali').value;

        if (!tglK) {
            alert('Isi tanggal kembali dulu!');
            return;
        }

        const formatTgl = (str) => {
            const d = new Date(str);
            return `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`;
        };

        document.getElementById('previewTglPinjam').textContent = formatTgl(tglP);
        document.getElementById('previewTglKembali').textContent = formatTgl(tglK);

        new bootstrap.Modal(document.getElementById('modalKonfirmasi')).show();
    }
</script>
@endsection
