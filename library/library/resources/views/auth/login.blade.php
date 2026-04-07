<!doctype html>
<html lang="th">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>เข้าสู่ระบบ | Library System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
      :root {
        --tni-blue: #00264d;
        --tni-red: #cc0000;
        --bg: #f6f8fb;
      }

      body {
        background: var(--bg);
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        margin: 0;
        display: flex;
        flex-direction: column;
      }

      /* ===== Navbar ===== */
      .navbar {
        background-color: var(--tni-blue) !important;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        justify-content: center; /* ชื่ออยู่ตรงกลาง */
      }
      .navbar-brand {
        color: #fff !important;
        font-weight: 700;
        font-size: 1.3rem;
        letter-spacing: 0.3px;
      }

      /* ===== Login Form ===== */
      main {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px 0;
      }

      .login-card {
        background: #fff;
        width: 100%;
        max-width: 420px;
        padding: 2.5rem 2rem;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        animation: fadeIn 0.6s ease;
      }

      h2 {
        text-align: center;
        color: var(--tni-blue);
        font-weight: 700;
        margin-bottom: 2rem;
      }

      label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.4rem;
        display: block;
      }

      input[type="email"],
      input[type="password"] {
        width: 100%;
        padding: 0.75rem 0.9rem;
        border: 1.8px solid #d9dce0;
        border-radius: 8px;
        background: #fff;
        transition: 0.25s;
      }

      input:focus {
        border-color: var(--tni-blue);
        outline: none;
        box-shadow: 0 0 0 0.12rem rgba(0, 38, 77, 0.15);
      }

      .btn-submit {
        width: 100%;
        background: var(--tni-blue);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.8rem;
        border-radius: 8px;
        transition: 0.25s;
        margin-top: 1.4rem;
        font-size: 16px;
      }

      .btn-submit:hover {
        background: var(--tni-red);
        transform: translateY(-2px);
      }

      .remember-me {
        margin-top: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 14px;
      }

      .link {
        display: block;
        text-align: center;
        margin-top: 1.3rem;
        color: var(--tni-blue);
        font-size: 0.95rem;
        text-decoration: none;
        transition: 0.25s;
      }

      .link:hover {
        color: var(--tni-red);
      }

      .back-btn {
        display: inline-block;
        margin-top: 1rem;
        background: transparent;
        border: 2px solid var(--tni-blue);
        color: var(--tni-blue);
        font-weight: 600;
        border-radius: 8px;
        padding: 0.6rem 1.2rem;
        text-decoration: none;
        transition: 0.25s;
      }

      .back-btn:hover {
        background: var(--tni-blue);
        color: #fff;
      }

      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
      }
    </style>
  </head>

  <body>
    <!-- ===== NAVBAR (ชื่ออยู่ตรงกลาง) ===== -->
    <nav class="navbar navbar-dark shadow-sm sticky-top">
      <a class="navbar-brand fw-bold text-center" href="#">
        Library System
      </a>
    </nav>

    <!-- ===== LOGIN FORM ===== -->
    <main>
      <div class="login-card">
        <h2>เข้าสู่ระบบ</h2>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <!-- Email -->
          <div>
            <label for="email">อีเมล</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>

          <!-- Password -->
          <div class="mt-3">
            <label for="password">รหัสผ่าน</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>

          <!-- Remember Me -->
          <div class="remember-me">
            <input id="remember_me" type="checkbox" name="remember">
            <span>จดจำฉันไว้</span>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn-submit">เข้าสู่ระบบ</button>

          <!-- Forgot -->
          {{-- @if (Route::has('password.request'))
            <a class="link" href="{{ route('password.request') }}">ลืมรหัสผ่าน?</a>
          @endif --}}

          <!-- Back -->
          <div class="text-center">
            <a href="{{ route('books.index') }}" class="back-btn">กลับหน้าหลัก</a>
          </div>
        </form>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>













