@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold">📊 Admin Dashboard</h2>
        <p class="text-muted mb-0">
            Welcome back, Admin 👋
        </p>
    </div>

   
</div>

<div class="row g-4">

    <!-- Documents -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="card-body bg-primary text-white p-4">

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase opacity-75">
                            Documents
                        </h6>

                        <h1 class="fw-bold mb-0">
                            {{ \App\Models\Document::count() }}
                        </h1>
                    </div>

                    <div style="font-size: 55px;">
                        📁
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Users -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="card-body bg-success text-white p-4">

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase opacity-75">
                            Users
                        </h6>

                        <h1 class="fw-bold mb-0">
                            {{ \App\Models\User::count() }}
                        </h1>
                    </div>

                    <div style="font-size: 55px;">
                        👤
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="card-body bg-dark text-white p-4">

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase opacity-75">
                            Categories
                        </h6>

                        <h1 class="fw-bold mb-0">
                            {{ \App\Models\Category::count() }}
                        </h1>
                    </div>

                    <div style="font-size: 55px;">
                        🗂️
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection