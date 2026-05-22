@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Detail Pelabuhan</h6>
    </div>
    <div class="card-body">
        <h4>{{ $pelabuhan->nama }}</h4>
        <p><strong>Kota:</strong> {{ $pelabuhan->kota ?? '-' }}</p>
        <p><strong>Kapasitas:</strong> {{ $pelabuhan->kapasitas ?? '-' }}</p>
        <p><strong>Alamat:</strong> {{ $pelabuhan->alamat ?? '-' }}</p>

        <h3 class="mt-4">Keberangkatan</h3>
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

        <a href="{{ route('pelabuhan.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('pelabuhan.edit', $pelabuhan) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('pelabuhan.destroy', $pelabuhan) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus pelabuhan ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>

@endsection
