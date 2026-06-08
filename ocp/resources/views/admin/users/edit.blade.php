@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
       
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0 text-dark fw-bold">
                        <i class="bi bi-pencil-square me-2 text-warning"></i> Edit User
                    </h5>
                </div>

              
                <div class="card-body p-4">
                    <form method="POST" action="/admin/users/update/{{ $user->id }}">
                        @csrf
                        {{-- Ila kanti khdam b PUT f l-route, t9dar t7at @method('PUT') hna --}}

                        <!-- Input dial l-Smiya -->
                        <div class="mb-3">
                            <label for="name" class="form-label small text-secondary fw-semibold">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ $user->name }}" 
                                   class="form-control bg-light border-0 py-2 px-3" placeholder="Enter full name" required>
                        </div>

                        <!-- Input dial l-Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label small text-secondary fw-semibold">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ $user->email }}" 
                                   class="form-control bg-light border-0 py-2 px-3" placeholder="Enter email address" required>
                        </div>

                        <!-- Select dial l-Role -->
                        <div class="mb-4">
                            <label for="role" class="form-label small text-secondary fw-semibold">User Role</label>
                            <select id="role" name="role" class="form-select bg-light border-0 py-2 px-3">
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="employe" {{ $user->role == 'employe' ? 'selected' : '' }}>Employé</option>
                            </select>
                        </div>

                        
                        <div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top">
                            <a href="/admin/users" class="btn btn-light px-4 text-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 fw-medium">Update User</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection