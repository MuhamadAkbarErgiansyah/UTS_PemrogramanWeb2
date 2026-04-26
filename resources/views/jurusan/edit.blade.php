@extends('layouts.app')

@section('title', 'Edit Jurusan - Sistem Akademik')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">
            <i class="fas fa-layer-group"></i> Edit Jurusan
        </h1>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="/jurusan/{{ $jurusan->id_jurusan }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="nama_jurusan" class="form-label">Nama Jurusan <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_jurusan') is-invalid @enderror" 
                            id="nama_jurusan" 
                            name="nama_jurusan" 
                            value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}"
                            placeholder="Contoh: Teknik Informatika"
                            required
                        >
                        @error('nama_jurusan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="akreditasi" class="form-label">Akreditasi</label>
                        <input 
                            type="text" 
                            class="form-control @error('akreditasi') is-invalid @enderror" 
                            id="akreditasi" 
                            name="akreditasi" 
                            value="{{ old('akreditasi', $jurusan->akreditasi) }}"
                            placeholder="Contoh: A, B, C"
                        >
                        @error('akreditasi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                        <a href="/jurusan" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
