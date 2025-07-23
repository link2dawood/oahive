<nav class="navbar navbar-expand-lg navbar-light bg-light flex-column align-items-start" style="min-height: 100vh; width: 220px; position: fixed;">
    <a class="navbar-brand mb-4" href="#">Admin</a>
    <ul class="nav flex-column w-100">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
        </li>
        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button class="btn btn-link nav-link p-0" type="submit">Log Out</button>
            </form>
        </li>
    </ul>
    <div class="mt-auto p-3 w-100 border-top">
        <div class="font-weight-bold">{{ Auth::user()->name }}</div>
        <div class="text-muted small">{{ Auth::user()->email }}</div>
    </div>
</nav>
