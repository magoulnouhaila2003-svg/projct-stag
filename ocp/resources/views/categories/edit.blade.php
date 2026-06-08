@extends('layouts.admin')

@section('content')

<h2>✏ Edit Category</h2>

<div class="card p-3">

<form method="POST" action="/admin/categories/update/{{ $category->id }}">
    @csrf

    <input class="form-control mb-2"
           type="text"
           name="nom"
           value="{{ $category->nom }}">

    <button class="btn btn-success">
        Update
    </button>

</form>

</div>

@endsection