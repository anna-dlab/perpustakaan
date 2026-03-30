@extends('layouts.auth')
@section('title', 'Register')
@section('subtitle', 'Buat Akun Baru')

@section('content')
<form method="POST" action="{{ route('user.register') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-bold">Nama Lengkap</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
            <input type="text" name="NamaLengkap" class="form-control" 
                   placeholder="Nama lengkap" value="{{ old('NamaLengkap') }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Username</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <input type="text" name="Username" class="form-control" 
                   placeholder="Username" value="{{ old('Username') }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" name="Email" class="form-control" 
                   placeholder="Email" value="{{ old('Email') }}" required>
        </div>
    </div>
   <div class="mb-3">
    <label class="form-label fw-bold">Kelas</label>
    <input type="text" name="Kelas" class="form-control" 
           placeholder="Kelas & Jurusan" 
           value="{{ old('Kelas') }}">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="Password" class="form-control" 
                   placeholder="Password (min. 6 karakter)" required>
        </div>
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold">Konfirmasi Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="Password_confirmation" class="form-control" 
                   placeholder="Ulangi password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-auth">
        <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
    </button>
    <hr>
    <p class="text-center mb-0">Sudah punya akun? 
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Login disini</a>
        
    </p>
</form>
@endsection
