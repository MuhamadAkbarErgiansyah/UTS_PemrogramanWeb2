@extends('layouts.app')

@section('title', 'Mahasiswa - Sistem Akademik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-users"></i> Daftar Mahasiswa</h1>
    <a href="/mahasiswa/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Mahasiswa
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/mahasiswa" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari NIM, nama, atau jurusan..." value="{{ $search ?? '' }}">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if($search)
                <a href="/mahasiswa" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($mahasiswa->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="20%">NIM</th>
                            <th width="30%">Nama</th>
                            <th width="25%">Jurusan</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa as $item)
                            <tr>
                                <td>{{ ($mahasiswa->currentPage() - 1) * $mahasiswa->perPage() + $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->nim }}</strong>
                                </td>
                                <td>{{ $item->nama }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $item->jurusan->nama_jurusan }}</span>
                                </td>
                                <td>
                                    <a href="/mahasiswa/{{ $item->id_mahasiswa }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="/mahasiswa/{{ $item->id_mahasiswa }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $mahasiswa->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada data mahasiswa. 
                <a href="/mahasiswa/create">Tambah Mahasiswa sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
