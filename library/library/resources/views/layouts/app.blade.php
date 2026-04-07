<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Library System</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- ===== Bootstrap & Icons ===== --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  {{-- ===== Custom CSS for each page (TNI Theme / etc.) ===== --}}
  @yield('css_before')

  {{-- ===== Extra styles from child views ===== --}}
  @stack('styles')
  @yield('head')

  {{-- ===== Global base style ===== --}}
  <style>
    :root {
      --blue-dark:#00264d;
      --red:#cc0000;
    }

    body {
      font-family:'Poppins', sans-serif;
      background-color:#fafbfd;
    }

    /* ===== Navbar ===== */
    .navbar {
      background:var(--blue-dark);
      font-weight:500;
      box-shadow:0 2px 4px rgba(0,0,0,0.1);
      padding:.6rem 1.2rem;
    }
    .navbar-brand {
      font-weight:700;
      color:#fff !important;
      margin-right:1.5rem;
    }
    .navbar-nav .nav-link {
      color:#fff !important;
      transition:.2s;
      margin-right:.75rem;
    }
    .navbar-nav .nav-link.active {
      color:#ff6666 !important;
      font-weight:700;
    }
    .navbar-nav .nav-link:hover {
      color:#ff6666 !important;
    }

    /* ===== Search box ===== */
    .search-box {
      position:relative;
      width:220px;
    }
    .search-box input {
      padding-left:2rem;
      border-radius:6px;
      font-size:.9rem;
    }
    .search-box i {
      position:absolute;
      top:50%;
      left:8px;
      transform:translateY(-50%);
      color:#555;
    }

    #mobileSearchContainer {
      display:none;
      background:var(--blue-dark);
      padding:.75rem 1.5rem;
      animation:fadeInDown .3s ease;
    }
    #mobileSearchContainer.active {
      display:block;
    }

    @keyframes fadeInDown {
      from { opacity:0; transform:translateY(-10px); }
      to { opacity:1; transform:translateY(0); }
    }

    @media (max-width: 992px){
      .search-desktop { display:none !important; }
      #btnToggleSearch { display:inline-block !important; }
    }

    /* ===== Page titles ===== */
    h3.page-title {
      font-weight:700;
      color:#0040a0;
      margin-top:40px;
      margin-bottom:25px;
    }
    h3.page-title span {
      color:var(--red);
    }
  </style>
</head>

<body>
  {{-- ===== NAVBAR ===== --}}
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="{{ route('books.index') }}">Library System</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-between" id="navbarMain">
        {{-- ===== LEFT MENU ===== --}}
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a>
          </li>

          @auth
            {{-- ===== STUDENT ===== --}}
            @if(auth()->user()->role === 'student')
              <li class="nav-item"><a class="nav-link {{ request()->routeIs('loans.mine') ? 'active' : '' }}" href="{{ route('loans.mine') }}">My Loans</a></li>
              <li class="nav-item"><a class="nav-link {{ request()->routeIs('fines.mine') ? 'active' : '' }}" href="{{ route('fines.mine') }}">My Fines</a></li>
              <li class="nav-item"><a class="nav-link {{ request()->routeIs('reservations.mine') ? 'active' : '' }}" href="{{ route('reservations.mine') }}">My Reservations</a></li>
            @endif

            {{-- ===== LIBRARIAN + ADMIN ===== --}}
            @if(in_array(auth()->user()->role, ['librarian', 'admin']))
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('librarian.dashboard') ? 'active' : '' }}"
                   href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('librarian.dashboard') }}">
                   Dashboard
                </a>
              </li>

              {{-- Librarian --}}
              @if(auth()->user()->role === 'librarian')
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('librarian.books.*') ? 'active' : '' }}" href="{{ route('librarian.books.index') }}">Manage Books</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('librarian.loans') ? 'active' : '' }}" href="{{ route('librarian.loans') }}">Loans</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('librarian.reservations') ? 'active' : '' }}" href="{{ route('librarian.reservations') }}">Reservations</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('librarian.fines') ? 'active' : '' }}" href="{{ route('librarian.fines') }}">Fines</a></li>
              @endif

              {{-- Admin --}}
              @if(auth()->user()->role === 'admin')
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">Reports</a></li>
              @endif
            @endif
          @endauth
        </ul>

        {{-- ===== RIGHT MENU ===== --}}
        <div class="d-flex align-items-center gap-2">
          <form class="search-box search-desktop" method="get" action="{{ route('books.index') }}">
            <i class="bi bi-search"></i>
            <input type="search" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Search...">
          </form>

          <button id="btnToggleSearch" class="btn btn-outline-light btn-sm d-none">
            <i class="bi bi-search"></i>
          </button>

          @auth
            <div class="dropdown">
              <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><a class="dropdown-item" href="{{ route('books.index') }}">Home</a></li>

                @if(in_array(auth()->user()->role, ['admin', 'librarian']))
                  <li>
                    <a class="dropdown-item"
                       href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('librarian.dashboard') }}">
                       Dashboard
                    </a>
                  </li>

                  @if(auth()->user()->role === 'librarian')
                    <li><a class="dropdown-item" href="{{ route('librarian.books.index') }}">Manage Books</a></li>
                    <li><a class="dropdown-item" href="{{ route('librarian.loans') }}">Loans</a></li>
                    <li><a class="dropdown-item" href="{{ route('librarian.reservations') }}">Reservations</a></li>
                    <li><a class="dropdown-item" href="{{ route('librarian.fines') }}">Fines</a></li>
                  @endif

                  @if(auth()->user()->role === 'admin')
                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Users</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.reports') }}">Reports</a></li>
                  @endif
                @elseif(auth()->user()->role === 'student')
                  <li><a class="dropdown-item" href="{{ route('loans.mine') }}">My Loans</a></li>
                  <li><a class="dropdown-item" href="{{ route('fines.mine') }}">My Fines</a></li>
                  <li><a class="dropdown-item" href="{{ route('reservations.mine') }}">My Reservations</a></li>
                @endif

                <li><hr class="dropdown-divider"></li>
                <li>
                  <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="dropdown-item text-danger fw-semibold">Logout</button>
                  </form>
                </li>
              </ul>
            </div>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  {{-- ===== Mobile Search ===== --}}
  <div id="mobileSearchContainer">
    <form class="search-box w-100" method="get" action="{{ route('books.index') }}">
      <i class="bi bi-search"></i>
      <input type="search" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Search...">
    </form>
  </div>

  {{-- ===== Main content ===== --}}
  <main class="container mt-4 mb-5">
    @yield('content')
  </main>

  {{-- ===== Bootstrap JS ===== --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  {{-- ===== Toggle mobile search ===== --}}
  <script>
    const btnToggleSearch = document.getElementById('btnToggleSearch');
    const mobileSearchContainer = document.getElementById('mobileSearchContainer');
    btnToggleSearch?.addEventListener('click', () => {
      mobileSearchContainer.classList.toggle('active');
      const input = mobileSearchContainer.querySelector('input');
      setTimeout(() => input?.focus(), 200);
    });
  </script>

  {{-- ===== Idle Auto Logout (10 minutes) ===== --}}
  <script>
    (function () {
      const IDLE_LIMIT = 10 * 60 * 1000;
      let idleTimer = null;

      function resetTimer() {
        if (idleTimer) clearTimeout(idleTimer);
        idleTimer = setTimeout(doLogout, IDLE_LIMIT);
      }

      async function doLogout() {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        try {
          await fetch("{{ route('logout') }}", {
            method: "POST",
            headers: { "X-CSRF-TOKEN": token }
          });
        } catch (e) {}
        finally { window.location.href = "{{ route('login') }}"; }
      }

      ['mousemove','keydown','click','touchstart','scroll'].forEach(evt => {
        window.addEventListener(evt, resetTimer, {passive: true});
      });

      resetTimer();
    })();
  </script>

  {{-- ===== For child pages ===== --}}
  @yield('scripts')
  @stack('scripts')
</body>
</html>

