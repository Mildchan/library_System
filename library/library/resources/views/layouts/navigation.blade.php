<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" style="background:#00264d;">
  <div class="container">
    {{-- LOGO / BRAND --}}
    <a class="navbar-brand fw-bold" href="{{ route('books.index') }}">Library System</a>

    {{-- TOGGLER (MOBILE) --}}
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      {{-- LEFT SIDE --}}
      <ul class="navbar-nav me-auto">
        {{-- Books --}}
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">
            Books
          </a>
        </li>

        @auth
          {{-- My Loans --}}
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('loans.mine') ? 'active' : '' }}" href="{{ route('loans.mine') }}">
              My Loans
            </a>
          </li>

          {{-- My Fines --}}
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('fines.mine') ? 'active' : '' }}" href="{{ route('fines.mine') }}">
              My Fines
            </a>
          </li>

          {{-- My Reservations + Badge --}}
          <li class="nav-item position-relative">
            @php
              $reserveCount = \App\Models\Reservation::where('user_id', auth()->id())
                  ->whereIn('status', ['pending','ready'])
                  ->count();
            @endphp
            <a class="nav-link {{ request()->routeIs('reservations.mine') ? 'active' : '' }}" href="{{ route('reservations.mine') }}">
              My Reservations
              @if($reserveCount > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">
                  {{ $reserveCount }}
                </span>
              @endif
            </a>
          </li>

          {{-- ADMIN MENU --}}
          @if(in_array(auth()->user()->role, ['admin','librarian']))
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}" href="{{ route('admin.books.index') }}">
                Admin
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                Reports
              </a>
            </li>
          @endif
        @endauth
      </ul>

      {{-- RIGHT SIDE --}}
      <ul class="navbar-nav ms-auto align-items-center">
        {{-- Search --}}
        <li class="nav-item me-2">
          <form class="d-flex" method="get" action="{{ route('books.index') }}">
            <input class="form-control form-control-sm me-2" name="q" value="{{ request('q') }}" placeholder="Search...">
          </form>
        </li>

        @auth
          {{-- USER DROPDOWN --}}
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button">
              {{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <li><a class="dropdown-item" href="{{ route('books.index') }}">Home</a></li>
              <li><a class="dropdown-item" href="{{ route('loans.mine') }}">My Loans</a></li>
              <li><a class="dropdown-item" href="{{ route('fines.mine') }}">My Fines</a></li>
              <li><a class="dropdown-item" href="{{ route('reservations.mine') }}">My Reservations</a></li>

              @if(in_array(auth()->user()->role, ['admin','librarian']))
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('admin.books.index') }}">Admin</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.reports') }}">Reports</a></li>
              @endif

              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger fw-semibold">Log out</button>
                </form>
              </li>
            </ul>
          </li>
        @else
          <li class="nav-item">
            <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

{{-- STYLES --}}
<style>
  .navbar {
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
  }

  .navbar-nav .nav-link.active {
    color: #ffcccc !important;
    font-weight: 600;
  }

  .navbar-nav .nav-link:hover {
    color: #ff6666 !important;
  }

  .navbar-brand {
    color: #fff !important;
    font-weight: 700;
  }

  .navbar-brand:hover {
    color: #ffcccc !important;
  }

  .navbar-dark .btn-outline-light {
    border-color: #ffffff;
  }

  .navbar-dark .btn-outline-light:hover {
    background: #cc0000;
    color: #fff;
    border-color: #cc0000;
  }
</style>



