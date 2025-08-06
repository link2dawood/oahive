@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Profile</h2>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="profile-tab" data-toggle="tab" href="#profile" role="tab">Profile Info</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="password-tab" data-toggle="tab" href="#password" role="tab">Change Password</a>
        </li>
    </ul>

    <div class="tab-content" id="profileTabsContent">
        <!-- Profile Info Tab -->
        <div class="tab-pane fade show active" id="profile" role="tabpanel">
            @if (session('status') === 'profile-updated')
                <div class="alert alert-success">Profile updated successfully!</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" class="form-control" type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>

        <!-- Change Password Tab -->
        <div class="tab-pane fade" id="password" role="tabpanel">
            @if (session('status') === 'password-updated')
                <div class="alert alert-success">Password updated successfully!</div>
            @endif

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input id="current_password" class="form-control" type="password" name="current_password" required>
                    @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input id="password" class="form-control" type="password" name="password" required>
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-warning">Change Password</button>
            </form>
        </div>

        <!-- Delete Account Tab -->
        <div class="tab-pane fade" id="delete" role="tabpanel">
            <h4 class="text-danger">Delete Account</h4>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')

                <div class="form-group">
                    <label for="password">Confirm Password</label>
                    <input id="password" class="form-control" type="password" name="password" required>
                    @error('userDeletion.password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to delete your account? This action is irreversible.')">
                    Delete Account
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
