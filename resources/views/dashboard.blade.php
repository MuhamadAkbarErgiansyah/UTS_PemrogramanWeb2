@extends('layouts.app')

@section('title', 'Dashboard - Sistem Akademik')

@section('content')
<div class="row mb-5">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="mb-1"><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                <p class="text-muted">Selamat datang, <strong>{{ Auth::user()->name }}</strong></p>
            </div>
            <div class="text-end">
                <small class="text-muted d-block">{{ now()->format('l, d F Y') }}</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-start border-5 border-primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-layer-group"></i> Total Jurusan</p>
                        <h2 class="text-primary mb-0">{{ $totalJurusan }}</h2>
                        <small class="text-muted">Program Studi Tersedia</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-4 rounded-circle">
                        <i class="fas fa-layer-group fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
            <a href="/jurusan" class="card-footer bg-transparent border-0 text-primary text-decoration-none d-block py-2">
                <i class="fas fa-arrow-right"></i> Lihat Detail
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-start border-5 border-success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-users"></i> Total Mahasiswa</p>
                        <h2 class="text-success mb-0">{{ $totalMahasiswa }}</h2>
                        <small class="text-muted">Mahasiswa Terdaftar</small>
                    </div>
                    <div class="bg-success bg-opacity-10 p-4 rounded-circle">
                        <i class="fas fa-users fa-2x text-success"></i>
                    </div>
                </div>
            </div>
            <a href="/mahasiswa" class="card-footer bg-transparent border-0 text-success text-decoration-none d-block py-2">
                <i class="fas fa-arrow-right"></i> Lihat Detail
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-start border-5 border-info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-book"></i> Total Matakuliah</p>
                        <h2 class="text-info mb-0">{{ $totalMatakuliah }}</h2>
                        <small class="text-muted">Mata Kuliah Tersedia</small>
                    </div>
                    <div class="bg-info bg-opacity-10 p-4 rounded-circle">
                        <i class="fas fa-book fa-2x text-info"></i>
                    </div>
                </div>
            </div>
            <a href="/matakuliah" class="card-footer bg-transparent border-0 text-info text-decoration-none d-block py-2">
                <i class="fas fa-arrow-right"></i> Lihat Detail
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-flash"></i> Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="/jurusan/create" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-plus-circle"></i><br>
                            <small>Tambah Jurusan</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="/mahasiswa/create" class="btn btn-outline-success w-100 py-3">
                            <i class="fas fa-user-plus"></i><br>
                            <small>Tambah Mahasiswa</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="/matakuliah/create" class="btn btn-outline-info w-100 py-3">
                            <i class="fas fa-plus-circle"></i><br>
                            <small>Tambah Matakuliah</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="/jurusan" class="btn btn-outline-secondary w-100 py-3">
                            <i class="fas fa-list"></i><br>
                            <small>Kelola Data</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-building"></i> Informasi</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Universitas</small>
                    <p class="mb-2"><strong>Universitas Teknologi Bandung</strong></p>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Mata Kuliah</small>
                    <p class="mb-2"><strong>Pemrograman Web 2</strong></p>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Dosen</small>
                    <p class="mb-2"><strong>Ipan Saepul Milal, S.Kom.</strong></p>
                </div>
                <div>
                    <small class="text-muted d-block">Kelas</small>
                    <p class="mb-0"><strong>TIF RP 23 CNS A</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
