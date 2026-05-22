@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Edit Keberangkatan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('keberangkatan.update', $keberangkatan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('keberangkatan._form')
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('keberangkatan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
