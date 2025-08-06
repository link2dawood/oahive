<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  @if(auth()->user()->role == 'admin')
    <a class="navbar-brand font-weight-bold" href="{{ url('/dashboard') }}">Admin Panel</a>
  @else
    <a class="navbar-brand font-weight-bold" href="{{ url('/dashboard') }}">User Panel</a>
  @endif

  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav mr-auto">
          <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
              <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
          </li>
          @if(auth()->user()->role == 'admin')
          <li class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
              <a class="nav-link" href="{{ route('admin.users') }}">Users</a>
          </li>
          @endif
      </ul>

      <ul class="navbar-nav ml-auto">
          <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  {{ Auth::user()->name }}
              </a>
              <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                  <span class="dropdown-item-text font-weight-bold">{{ Auth::user()->name }}</span>
                  <span class="dropdown-item-text text-muted small">{{ Auth::user()->email }}</span>
                  <div class="dropdown-divider"></div>

                  <!-- Profile item using profile.edit route -->
                  <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>

                  <div class="dropdown-divider"></div>

                  <form method="POST" action="{{ route('logout') }}" class="px-3">
                      @csrf
                      <button class="btn btn-outline-danger btn-block btn-sm" type="submit">Log Out</button>
                  </form>
              </div>
          </li>
      </ul>
  </div>
</nav>
