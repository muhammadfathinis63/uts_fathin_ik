@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Detail Kapal</h6>
    </div>
    <div class="card-body">
        <h4>{{ $kapal->nama }}</h4>
        <p><strong>Tipe:</strong> {{ $kapal->tipe ?? '-' }}</p>
        <p><strong>Kapasitas:</strong> {{ $kapal->kapasitas ?? '-' }}</p>
        <p><strong>Registrasi:</strong> {{ $kapal->registrasi ?? '-' }}</p>

        <a href="{{ route('kapal.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('kapal.edit', $kapal) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('kapal.destroy', $kapal) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kapal ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection
