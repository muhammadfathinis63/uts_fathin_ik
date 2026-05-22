@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Edit Kapal</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('kapal.update', $kapal) }}" method="POST">
            @csrf
            @method('PUT')
            @include('kapal._form')
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('kapal.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
