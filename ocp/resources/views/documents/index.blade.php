@extends('layouts.admin')

@section('content')

<!-- PAGE HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">📄 Documents Management</h2>
        <p class="text-muted mb-0">
            Manage all your documents easily
        </p>
    </div>

    <span class="badge bg-primary p-2 fs-6 shadow-sm">
        {{ $documents->total() }} Documents
    </span>

</div>

<!-- SEARCH CARD -->
<div class="card shadow-sm border-0 rounded-4 mb-4">

    <div class="card-body">

        <h5 class="mb-3 fw-bold">
            🔍 Search Documents
        </h5>

        <form method="GET" class="row g-3">

            <div class="col-md-3">
                <input 
                    class="form-control rounded-3"
                    type="text"
                    name="titre"
                    placeholder="Search by title"
                    value="{{ request('titre') }}"
                >
            </div>

            <div class="col-md-2">
                <input 
                    class="form-control rounded-3"
                    type="text"
                    name="type"
                    placeholder="Document type"
                    value="{{ request('type') }}"
                >
            </div>

            <div class="col-md-2">
                <input 
                    class="form-control rounded-3"
                    type="date"
                    name="date_document"
                    value="{{ request('date_document') }}"
                >
            </div>

            <div class="col-md-3">
                <select class="form-select rounded-3" name="category_id">

                    <option value="">
                        All categories
                    </option>

                    @foreach($categories as $cat)

                        <option 
                            value="{{ $cat->id }}"
                            {{ request('category_id') == $cat->id ? 'selected' : '' }}
                        >
                            {{ $cat->nom }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-md-2 d-grid">

                <button class="btn btn-primary rounded-3 fw-semibold">
                    🔍 Search
                </button>

            </div>

        </form>

    </div>

</div>

<!-- ADD DOCUMENT -->
@auth
@if(auth()->user()->role === 'admin')

<div class="card shadow-sm border-0 rounded-4 mb-4">

    <div class="card-body">

        <h5 class="fw-bold mb-4">
            ➕ Add New Document
        </h5>

        <form method="POST" action="/admin/documents" enctype="multipart/form-data">

            @csrf

            <div class="row g-3">

                <div class="col-md-3">
                    <input 
                        class="form-control rounded-3"
                        name="titre"
                        placeholder="Document title"
                        required
                    >
                </div>

                <div class="col-md-2">
                    <input 
                        class="form-control rounded-3"
                        name="type"
                        placeholder="Type"
                        required
                    >
                </div>

                <div class="col-md-2">
                    <input 
                        class="form-control rounded-3"
                        type="date"
                        name="date_document"
                        required
                    >
                </div>

                <div class="col-md-2">
                    <input 
                        class="form-control rounded-3"
                        name="equipement"
                        placeholder="Equipement"
                    >
                </div>

                <div class="col-md-3">

                    <select class="form-select rounded-3" name="category_id" required>

                        @foreach($categories as $cat)

                            <option value="{{ $cat->id }}">
                                {{ $cat->nom }}
                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="row mt-3 align-items-center">

                <div class="col-md-6">

                    <input 
                        class="form-control rounded-3"
                        type="file"
                        name="fichier"
                        required
                    >

                </div>

                <div class="col-md-2">

                    <button class="btn btn-success rounded-3 w-100 fw-semibold">
                        ➕ Add
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endif
@endauth

<!-- DOCUMENTS TABLE -->
<div class="card shadow-sm border-0 rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle table-hover">

                <thead>

                    <tr class="table-dark">

                        <th>#</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>File</th>

                        @auth
                        @if(auth()->user()->role === 'admin')
                            <th class="text-center">
                                Actions
                            </th>
                        @endif
                        @endauth

                    </tr>

                </thead>

                <tbody>

                @forelse($documents as $doc)

                    <tr>

                        <td class="fw-semibold">
                            {{ $doc->id }}
                        </td>

                        <td>
                            {{ $doc->titre }}
                        </td>

                        <td>
                            <span class="badge bg-info px-3 py-2">
                                {{ $doc->type }}
                            </span>
                        </td>

                        <td>
                            {{ $doc->category->nom ?? '-' }}
                        </td>

                        <td>

                            <a 
                                class="btn btn-outline-primary btn-sm rounded-3"
                                href="{{ asset('storage/'.$doc->fichier) }}"
                                target="_blank"
                            >
                                👁 View
                            </a>

                        </td>

                        @auth
                        @if(auth()->user()->role === 'admin')

                        <td class="text-center">

                            <a 
                                class="btn btn-warning btn-sm rounded-3"
                                href="/admin/documents/edit/{{ $doc->id }}"
                            >
                                ✏ Edit
                            </a>

                            <form 
                                method="POST"
                                action="/admin/documents/{{ $doc->id }}"
                                style="display:inline;"
                            >

                                @csrf
                                @method('DELETE')

                                <button 
                                    class="btn btn-danger btn-sm rounded-3"
                                    onclick="return confirm('Delete this document ?')"
                                >
                                    🗑 Delete
                                </button>

                            </form>

                        </td>

                        @endif
                        @endauth

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5 text-muted">

                            <h5>
                                ❌ No documents found
                            </h5>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="mt-4 d-flex justify-content-center">

            {{ $documents->links() }}

        </div>

    </div>

</div>

@endsection