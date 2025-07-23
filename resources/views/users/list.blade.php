@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Google Redirect Campaigns --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Users</h4>
        <a href="{{route('admin.user.create')}}" class="btn btn-success">+ Add User</a>
    </div>

    <div class="d-flex gap-2 mb-3">
        <button class="btn btn-outline-secondary btn-sm">A-Z</button>
        <button class="btn btn-outline-secondary btn-sm">Z-A</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>SR #</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th colspan="3" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                         <td>{{ $user->email }}</td>
                        <td>
                            {{ @$user->mobile }}
                        </td>
                            <td>
                            <a href="{{route('admin.user.edit',$user->id)}}" class="btn btn-warning btn-sm btn-icon">✏️</a>
                        </td>
                        <td>
                            <a href="{{route('admin.user.delete',$user->id)}}" class="btn btn-danger btn-sm btn-icon">🗑️</a>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


</div>

@push('styles')
<style>
    .btn-copy {
        width: 180px;
    }
    .btn-icon {
        width: 40px;
    }
    table th, table td {
        vertical-align: middle;
    }
</style>
@endpush


@endsection
