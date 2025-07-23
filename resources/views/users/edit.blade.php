@extends('layouts.app')

@section('content')
<div class="container-fluid bg-light min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h3 class="card-title mb-0 text-dark d-flex align-items-center">
                            <i class="fas fa-plus-circle text-muted mr-3"></i>
                            Edit User
                        </h3>
                    </div>
                    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


                    <div class="card-body px-4 pb-4">
<form action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf


    <!-- Name -->
    <div class="form-group mb-4">
        <label for="name" class="form-label font-weight-medium text-dark">Name</label>
        <input type="text" class="form-control form-control-lg" name="name" value="{{ old('name', $user->name) }}" required>
    </div>

    <!-- Email -->
    <div class="form-group mb-4">
        <label for="email" class="form-label font-weight-medium text-dark">Email</label>
        <input type="email" class="form-control form-control-lg" name="email" value="{{ old('email', $user->email) }}" required>
    </div>

    <!-- Mobile -->
    <div class="form-group mb-4">
        <label for="mobile" class="form-label font-weight-medium text-dark">Mobile</label>
        <input type="text" class="form-control form-control-lg" name="mobile" value="{{ old('mobile', $user->mobile) }}" required>
    </div>

    <!-- Password (optional) -->
    <div class="form-group mb-4">
        <label for="password" class="form-label font-weight-medium text-dark">Password (leave blank to keep current)</label>
        <input type="password" class="form-control form-control-lg" name="password" placeholder="Enter new password">
    </div>

    <button type="submit" class="btn btn-success">Update</button>
</form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles for Bootstrap v4 -->
<style>
    .bg-light {
        background-color: #f8f9fa !important;
    }

    .form-label {
        color: #495057;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
    }

    .input-group-text {
        color: #6c757d;
        background-color: #f8f9fa;
        border-color: #ced4da;
    }

    .card {
        border-radius: 12px;
    }

    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        font-weight: 500;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .custom-file-label::after {
        content: "Browse";
    }

    .keyword-row {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .text-primary {
        color: #007bff !important;
    }

    .text-primary:hover {
        color: #0056b3 !important;
        text-decoration: none;
    }
</style>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>



@endsection
