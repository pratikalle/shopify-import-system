@extends('layouts.app')

@section('content')

<h2>Upload CSV</h2>

@if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

@endif

<form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <input type="file" name="csv_file" class="form-control">
    </div>

    <button class="btn btn-primary"> Upload CSV</button>

</form>

@endsection