<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Library System') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Theme -->
    <style>
      :root{
        --tni-blue:#003366;
        --tni-red:#cc0000;
        --bg:#f5f7fa;
        --ink:#1b1b1b;
      }

      body{
        background: var(--bg);
        font-family: 'Poppins', sans-serif;
        margin:0;
        min-height:100vh;
        display:flex;
        flex-direction:column;
      }

      /* ===== NAVBAR (เหมือนทุกหน้า) ===== */
      nav.navbar{
        background:var(--tni-blue);
        padding:.8rem 2rem;
      }
      .navbar-brand{
        font-weight:700;
        color:#fff !important;
      }
      .navbar-nav .nav-link{
        color:#fff !important;
        font-weight:500;
        margin-right:1rem;
        transition:.25s;
      }
      .navbar-nav .nav-link:hover{
        color:#ffdede !important;
      }

      /* ===== AUTH CONTAINER ===== */
      .auth-wrapper{
        flex:1;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:40px 0;
      }

      .auth-container{
        width:100%;
        max-width:420px;
        background:#fff;
        border-radius:16px;
        box-shadow:0 5px 30px rgba(0,0,0,.06);
        padding:2.5rem 2.5rem;
        animation: fadeIn .6s ease;
        border-top:6px solid var(--tni-blue);
      }

      .auth-container h2{
        text-align:center;
        font-weight:700;
        color:var(--tni-blue);
        margin-bottom:1.5rem;
      }

      label{
        font-weight:600;
        color:#333;
        margin-bottom:.4rem;
        display:block;
      }

      input[type="email"],
      input[type="password"],
      input[type="text"]{
        width:100%;
        padding:.65rem .8rem;
        border:2px solid #e4e8ec;
        border-radius:10px;
        transition:.25s;
      }

      input:focus{
        border-color: var(--tni-blue);
        outline:none;
        box-shadow:0 0 0 .15rem rgba(0,51,102,.25);
      }

      .btn-main{
        width:100%;
        background:var(--tni-blue);
        border:2px solid var(--tni-blue);
        color:#fff;
        font-weight:600;
        padding:.65rem;
        border-radius:10px;
        transition:.25s;
        margin-top:1.2rem;
      }

      .btn-main:hover{
        background:var(--tni-red);
        border-color:var(--tni-red);
        transform: translateY(-2px);
      }

      .remember-me{
        margin-top:.8rem;
        display:flex;
        align-items:center;
        gap:.4rem;
      }

      .link{
        display:block;
        text-align:center;
        margin-top:1rem;
        color:var(--tni-blue);
        font-size:.9rem;
        text-decoration:none;
      }
      .link:hover{ color:var(--tni-red); }

      @keyframes fadeIn{
        from{opacity:0;transform:translateY(20px);}
        to{opacity:1;transform:translateY(0);}
      }

      footer{
        text-align:center;
        color:#999;
        font-size:.85rem;
        padding:1rem 0;
      }
    </style>
  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">Library</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Books</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- CONTENT SLOT -->
    <div class="auth-wrapper">
      <div class="auth-container">
        {{ $slot }}
      </div>
    </div>

    <footer>
      Thai-Nichi Institute of Technology | Library System © 2025
    </footer>
  </body>
</html>
