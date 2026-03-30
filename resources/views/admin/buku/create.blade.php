@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('user-name', Auth::guard('admin')->user()->NamaLengkap)
@section('logout-route', route('logout'))

@section('sidebar-menu')
    <div class="sidebar-heading">Main Menu</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="fas fa-th-large"></i> Dashboard
    </a>
    <div class="sidebar-heading">Manajemen</div>
    <a href="{{ route('admin.buku.index') }}" class="nav-link active">
        <i class="fas fa-book"></i> Data Buku
    </a>
    <a href="#" class="nav-link"><i class="fas fa-tags"></i> Kategori Buku</a>
    <a href="#" class="nav-link"><i class="fas fa-users"></i> Data User</a>
    <a href="#" class="nav-link"><i class="fas fa-user-tie"></i> Data Petugas</a>
    <div class="sidebar-heading">Transaksi</div>
    <a href="#" class="nav-link"><i class="fas fa-hand-holding-heart"></i> Peminjaman</a>
    <a href="#" class="nav-link"><i class="fas fa-undo"></i> Pengembalian</a>
    <a href="#" class="nav-link"><i class="fas fa-star"></i> Ulasan Buku</a>
    <div class="sidebar-heading">Laporan</div>
    <a href="#" class="nav-link"><i class="fas fa-chart-bar"></i> Laporan</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header p-3">
        <i class="fas fa-plus me-2 text-primary"></i>Form Tambah Buku
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)
                    <div>• {{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="Judul" class="form-control" value="{{ old('Judul') }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penulis <span class="text-danger">*</span></label>
                            <input type="text" name="Penulis" class="form-control" value="{{ old('Penulis') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" name="Penerbit" class="form-control" value="{{ old('Penerbit') }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" name="TahunTerbit" class="form-control" value="{{ old('TahunTerbit') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="Stok" class="form-control" value="{{ old('Stok', 1) }}" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sinopsis</label>
                        <textarea name="Sinopsis" class="form-control" rows="4">{{ old('Sinopsis') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <div class="row">
                            @foreach($kategori as $kat)
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="kategori[]" value="{{ $kat->KategoriID }}"
                                           {{ in_array($kat->KategoriID, old('kategori', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ $kat->NamaKategori }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Cover Buku</label>
                        <input type="file" name="Cover" class="form-control" accept="image/*"
                               onchange="previewImage(this)">
                        <div class="mt-2 text-center">
                            <img id="preview" src="#" alt="Preview" 
                                 style="max-width:100%;max-height:200px;display:none;border-radius:8px;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection