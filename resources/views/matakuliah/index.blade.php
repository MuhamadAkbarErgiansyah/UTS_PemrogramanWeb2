@extends('layouts.app')

@section('title', 'Matakuliah - Sistem Akademik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-book"></i> Daftar Matakuliah</h1>
    <a href="/matakuliah/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Matakuliah
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/matakuliah" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari nama matakuliah atau jurusan..." value="{{ $search ?? '' }}">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if($search)
                <a href="/matakuliah" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($matakuliah->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">Nama Matakuliah</th>
                            <th width="15%">SKS</th>
                            <th width="25%">Jurusan</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($matakuliah as $item)
                            <tr>
                                <td>{{ ($matakuliah->currentPage() - 1) * $matakuliah->perPage() + $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->nama_matakuliah }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $item->sks }} SKS</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $item->jurusan->nama_jurusan }}</span>
                                </td>
                                <td>
                                    <a href="/matakuliah/{{ $item->id_matakuliah }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="/matakuliah/{{ $item->id_matakuliah }}" style="display: inline;">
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
                {{ $matakuliah->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada data matakuliah. 
                <a href="/matakuliah/create">Tambah Matakuliah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection

