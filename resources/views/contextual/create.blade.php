@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Create Contextual Campaign</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('contextual.campaign.store') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="name">Campaign Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="asin">ASIN</label>
                            <input type="text" class="form-control" id="asin" name="asin" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="keywords">Keywords (comma separated)</label>
                            <input type="text" class="form-control" id="keywords" name="keywords" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="link">Campaign Link</label>
                            <input type="url" class="form-control" id="link" name="link" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Create Campaign</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
