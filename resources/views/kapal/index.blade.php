@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Kapal</h6>
        <a href="{{ route('kapal.create') }}" class="btn btn-sm btn-primary">Tambah Kapal</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th>Kapasitas</th>
                        <th>Registrasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kapals as $kapal)
                    <tr>
                        <td>{{ $kapal->nama }}</td>
                        <td>{{ $kapal->tipe }}</td>
                        <td>{{ $kapal->kapasitas }}</td>
                        <td>{{ $kapal->registrasi }}</td>
                        <td>
                            <a href="{{ route('kapal.show', $kapal) }}" class="btn btn-sm btn-info">Lihat</a>
                            <a href="{{ route('kapal.edit', $kapal) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('kapal.destroy', $kapal) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kapal ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
