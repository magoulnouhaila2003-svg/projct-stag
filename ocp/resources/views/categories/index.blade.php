@extends('layouts.admin')

@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">📁 Categories Management</h2>
        <p class="text-muted mb-0">Create and manage document categories</p>
    </div>

    <span class="badge bg-dark p-2 fs-6 shadow-sm">
        {{ $categories->count() }} Categories
    </span>

</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-body">

        <h5 class="fw-bold mb-3">
            ➕ Add New Category
        </h5>

        <form method="POST" action="/admin/categories">

            @csrf

            <div class="row g-3 align-items-center">

                <div class="col-md-8">

                    <input 
                        class="form-control rounded-3"
                        name="nom"
                        placeholder="Enter category name"
                        required
                    >

                </div>

                <div class="col-md-4 d-grid">

                    <button class="btn btn-success rounded-3 fw-semibold">
                        ➕ Add Category
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle table-hover">

                <thead>

                    <tr class="table-dark">

                        <th>#</th>
                        <th>Category Name</th>
                        <th class="text-center">Actions</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($categories as $cat)

                    <tr>

                        <td class="fw-semibold">
                            {{ $cat->id }}
                        </td>

                        <td>
                            <span class="fw-semibold">
                                {{ $cat->nom }}
                            </span>
                        </td>

                        <td class="text-center">

                            <a 
                                class="btn btn-warning btn-sm rounded-3"
                                href="/admin/categories/edit/{{ $cat->id }}"
                            >
                                ✏ Edit
                            </a>

                            <form 
                                method="POST"
                                action="/admin/categories/{{ $cat->id }}"
                                style="display:inline-block;"
                            >

                                @csrf
                                @method('DELETE')

                                <button 
                                    class="btn btn-danger btn-sm rounded-3"
                                    onclick="return confirm('Are you sure you want to delete this category?')"
                                >
                                    🗑 Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="text-center py-5 text-muted">

                            <h5>
                                ❌ No categories found
                            </h5>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection