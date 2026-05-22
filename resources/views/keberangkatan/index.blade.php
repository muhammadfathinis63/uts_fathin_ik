@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Keberangkatan</h6>
        <a href="{{ route('keberangkatan.create') }}" class="btn btn-sm btn-primary">Tambah Keberangkatan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Kapal</th>
                        <th>Pelabuhan</th>
                        <th>Tujuan</th>
                        <th>Berangkat</th>
                        <th>Tiba</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($keberangkatans as $item)
                    <tr>
                        <td>{{ $item->kapal->nama ?? '-' }}</td>
                        <td>{{ $item->pelabuhan->nama ?? '-' }}</td>
                        <td>{{ $item->tujuan }}</td>
                        <td>{{ $item->waktu_berangkat }}</td>
                        <td>{{ $item->waktu_tiba }}</td>
                        <td>
                            <a href="{{ route('keberangkatan.show', $item) }}" class="btn btn-sm btn-info">Lihat</a>
                            <a href="{{ route('keberangkatan.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('keberangkatan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus keberangkatan ini?')">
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
