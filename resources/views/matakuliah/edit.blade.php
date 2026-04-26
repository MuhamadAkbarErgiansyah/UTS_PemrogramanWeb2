@extends('layouts.app')

@section('title', 'Edit Matakuliah - Sistem Akademik')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4">
            <i class="fas fa-book-edit"></i> Edit Matakuliah
        </h1>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="/matakuliah/{{ $matakuliah->id_matakuliah }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="nama_matakuliah" class="form-label">Nama Matakuliah <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control @error('nama_matakuliah') is-invalid @enderror" 
                            id="nama_matakuliah" 
                            name="nama_matakuliah" 
                            value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}"
                            placeholder="Contoh: Pemrograman Web"
                            required
                        >
                        @error('nama_matakuliah')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="sks" class="form-label">SKS (Satuan Kredit Semester) <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            class="form-control @error('sks') is-invalid @enderror" 
                            id="sks" 
                            name="sks" 
                            value="{{ old('sks', $matakuliah->sks) }}"
                            placeholder="Contoh: 3"
                            min="1"
                            max="6"
                            required
                        >
                        @error('sks')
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
                                <option value="{{ $item->id_jurusan }}" {{ old('id_jurusan', $matakuliah->id_jurusan) == $item->id_jurusan ? 'selected' : '' }}>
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
                        <a href="/matakuliah" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
