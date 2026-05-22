@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Edit Pelabuhan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('pelabuhan.update', $pelabuhan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('pelabuhan._form')
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('pelabuhan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

@endsection
