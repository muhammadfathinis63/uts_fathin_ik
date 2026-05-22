@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Detail Keberangkatan</h6>
    </div>
    <div class="card-body">
        <h4>{{ $keberangkatan->tujuan }}</h4>
        <p><strong>Kapal:</strong> {{ $keberangkatan->kapal->nama ?? '-' }}</p>
        <p><strong>Pelabuhan:</strong> {{ $keberangkatan->pelabuhan->nama ?? '-' }}</p>
        <p><strong>Waktu Berangkat:</strong> {{ $keberangkatan->waktu_berangkat ?? '-' }}</p>
        <p><strong>Waktu Tiba:</strong> {{ $keberangkatan->waktu_tiba ?? '-' }}</p>

        <a href="{{ route('keberangkatan.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('keberangkatan.edit', $keberangkatan) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('keberangkatan.destroy', $keberangkatan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus keberangkatan ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection
