@extends('layouts.app')

@section('title', 'Jurusan - Sistem Akademik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-layer-group"></i> Daftar Jurusan</h1>
    <a href="/jurusan/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Jurusan
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/jurusan" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau akreditasi..." value="{{ $search ?? '' }}">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if($search)
                <a href="/jurusan" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($jurusan->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="40%">Nama Jurusan</th>
                            <th width="25%">Akreditasi</th>
                            <th width="30%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jurusan as $item)
                            <tr>
                                <td>{{ ($jurusan->currentPage() - 1) * $jurusan->perPage() + $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->nama_jurusan }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $item->akreditasi ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <a href="/jurusan/{{ $item->id_jurusan }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="/jurusan/{{ $item->id_jurusan }}" style="display: inline;">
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
                {{ $jurusan->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada data jurusan. 
                <a href="/jurusan/create">Tambah Jurusan sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
