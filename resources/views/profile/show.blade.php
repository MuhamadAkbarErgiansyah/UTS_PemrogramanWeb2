@extends('layouts.app')

@section('title', 'Profile - Sistem Akademik')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-circle"></i> Profil Pengguna</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar bg-primary bg-opacity-10 p-5 rounded-circle d-inline-block">
                        <i class="fas fa-user fa-5x text-primary"></i>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted"><strong>Nama</strong></label>
                    <p class="form-control-plaintext">{{ $user->name }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted"><strong>Email</strong></label>
                    <p class="form-control-plaintext">{{ $user->email }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted"><strong>Terdaftar Sejak</strong></label>
                    <p class="form-control-plaintext">{{ $user->created_at->format('d F Y H:i') }}</p>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="/dashboard" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                    <form method="POST" action="/logout" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
