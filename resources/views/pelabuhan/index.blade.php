@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Pelabuhan</h6>
        <a href="{{ route('pelabuhan.create') }}" class="btn btn-sm btn-primary">Tambah Pelabuhan</a>
    </div>
    <div class="card-body">
        @foreach($pelabuhans as $pelabuhan)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $pelabuhan->nama }} — {{ $pelabuhan->kota }}</h5>
                            <p class="card-text">Alamat: {{ $pelabuhan->alamat ?? '-' }} | Kapasitas: {{ $pelabuhan->kapasitas ?? '-' }}</p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('pelabuhan.show', $pelabuhan) }}" class="btn btn-sm btn-info">Lihat</a>
                            <a href="{{ route('pelabuhan.edit', $pelabuhan) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('pelabuhan.destroy', $pelabuhan) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus pelabuhan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>

                    <h6 class="mt-3">Keberangkatan</h6>
                    @if($pelabuhan->keberangkatans->isEmpty())
                        <p class="text-muted">Belum ada keberangkatan.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kapal</th>
                                        <th>Tujuan</th>
                                        <th>Waktu Berangkat</th>
                                        <th>Waktu Tiba</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pelabuhan->keberangkatans as $k)
                                    <tr>
                                        <td>{{ $k->kapal->nama ?? '—' }}</td>
                                        <td>{{ $k->tujuan }}</td>
                                        <td>{{ $k->waktu_berangkat }}</td>
                                        <td>{{ $k->waktu_tiba }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
