@extends('layouts.app')

@section('title', 'Edit Mahasiswa - Sistem Akademik')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">
            <i class="fas fa-user-edit"></i> Edit Mahasiswa
        </h1>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="/mahasiswa/{{ $mahasiswa->id_mahasiswa }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="nim" class="form-label">Nomor Induk Mahasiswa (NIM) <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nim') is-invalid @enderror" 
                            id="nim" 
                            name="nim" 
                            value="{{ old('nim', $mahasiswa->nim) }}"
                            placeholder="Contoh: 23552011067"
                            required
                        >
                        @error('nim')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="nama" class="form-label">Nama Mahasiswa <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nama') is-invalid @enderror" 
                            id="nama" 
                            name="nama" 
                            value="{{ old('nama', $mahasiswa->nama) }}"
                            placeholder="Contoh: Muhammad Alphin"
                            required
                        >
                        @error('nama')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="id_jurusan" class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <select 
                            class="form-control @error('id_jurusan') is-invalid @enderror" 
                            id="id_jurusan" 
                            name="id_jurusan"
                            required
                        >
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusan as $item)
                                <option value="{{ $item->id_jurusan }}" {{ old('id_jurusan', $mahasiswa->id_jurusan) == $item->id_jurusan ? 'selected' : '' }}>
                                    {{ $item->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_jurusan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                        <a href="/mahasiswa" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
