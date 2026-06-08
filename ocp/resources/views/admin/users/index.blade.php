@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Card Container lli kat3ti drayef w nadra pro -->
    <div class="card shadow-sm border-0">
        <!-- Card Header fih l-3onwan w alignment n9i -->
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom-0">
            <h5 class="mb-0 text-dark fw-bold">
                <i class="bi bi-people me-2 text-secondary"></i> Users List
            </h5>
        </div>

        <!-- Table Responsive bach tkhdam hta f talifone mzyan -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light text-secondary text-uppercase fs-7">
                    <tr>
                        <th class="ps-4" style="width: 80px;">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-end pe-4" style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <!-- ID columns dima m9ada f l-bidaya -->
                        <td class="ps-4 fw-medium text-secondary">#{{ $user->id }}</td>
                        
                        <!-- Name m3a chwya dial l-wdo7 -->
                        <td>
                            <span class="fw-semibold text-dark">{{ $user->name }}</span>
                        </td>
                        
                        
                        <td class="text-muted">{{ $user->email }}</td>
                        
                        
                        <td>
                            @if($user->role == 'admin')
                                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">Admin</span>
                            @else
                                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">Employé</span>
                            @endif
                        </td>

                        <!-- Actions alignés l-gass (droite) bach tji l-khdma n9iya -->
                        <td class="text-end pe-4">
                          
                            <a href="/admin/users/edit/{{ $user->id }}" class="btn btn-outline-warning btn-sm border-0 me-1" title="Edit User">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                           
                            <form action="/admin/users/{{ $user->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm border-0" 
                                        onclick="return confirm('Delete this user?')" title="Delete User">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection