@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Keberangkatan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('keberangkatan.store') }}" method="POST">
            @csrf
            @include('keberangkatan._form')
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('keberangkatan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
