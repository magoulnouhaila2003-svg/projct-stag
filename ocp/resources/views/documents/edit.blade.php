@extends('layouts.admin')

@section('content')

<h2 class="mb-4">✏ Modifier Document</h2>

<div class="card p-4 shadow-sm">

<form method="POST" action="/admin/documents/update/{{ $document->id }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-3">

        <!-- Titre -->
        <div class="col-md-6">
            <label class="form-label">Titre</label>
            <input class="form-control" type="text" name="titre"
                   value="{{ $document->titre }}" required>
        </div>

        <!-- Type -->
        <div class="col-md-6">
            <label class="form-label">Type</label>
            <input class="form-control" type="text" name="type"
                   value="{{ $document->type }}" required>
        </div>

        <!-- Date -->
        <div class="col-md-4">
            <label class="form-label">Date</label>
            <input class="form-control" type="date" name="date_document"
                   value="{{ $document->date_document }}" required>
        </div>

    
        <div class="col-md-4">
            <label class="form-label">Equipement</label>
            <input class="form-control" type="text" name="equipement"
                   value="{{ $document->equipement }}">
        </div>

        <!-- Category -->
        <div class="col-md-4">
            <label class="form-label">Catégorie</label>
            <select class="form-select" name="category_id" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ $cat->id == $document->category_id ? 'selected' : '' }}>
                        {{ $cat->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- File -->
        <div class="col-md-6">
            <label class="form-label">Changer fichier (PDF)</label>
            <input class="form-control" type="file" name="fichier">
        </div>

        <div class="col-md-6">
            <label class="form-label">Fichier actuel</label><br>
            <a class="btn btn-outline-primary btn-sm"
               href="{{ asset('storage/'.$document->fichier) }}"
               target="_blank">
                📄 Voir PDF
            </a>
        </div>

    </div>

    <div class="mt-4 d-flex gap-2">

        <button class="btn btn-success">
            💾 Update
        </button>

        <a href="/documents" class="btn btn-secondary">
            ⬅ Retour
        </a>

    </div>

</form>

</div>

@endsection