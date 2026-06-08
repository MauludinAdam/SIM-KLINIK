<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Dokter</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  {{-- cdn fontawesome --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #0c523c);
      height: 100vh;
    }

    .login-card {
      border-radius: 10px;
      overflow: hidden;
    }

    .left-side {
       background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
      url('https://images.unsplash.com/photo-1579684385127-1ef15d508118') no-repeat center;
      background-size: cover;
      min-height: 400px;
    }

    .left-content {
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 30px;
    }

    .left-content i {
      font-size: 60px;
      margin-bottom: 15px;
    }

     .btn-custom {
      background: #43cea2;
      border: none;
    }

    .btn-custom:hover {
      background: #36b18a;
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card login-card shadow-lg">
        <div class="row g-0">

          <!-- Kiri (Gambar Dokter) -->
          <div class="col-md-6 d-none d-md-block left-side">
            <div class="left-content text-white">
              <i class="bi bi-heart-pulse-fill"></i>
              <h2>Selamat Datang</h2>
              <p>Bergabunglah dengan sistem layanan kesehatan kami untuk pengalaman yang lebih baik.</p>
            </div>
          </div>

          <!-- Kanan (Form Login) -->
          <div class="col-md-6 p-4">
            <div class="logo text-center">
                <img src="{{ asset('image/logoseh.webp') }}" width="100" alt="">
            </div>
            <h3 class="mb-4 text-center">Login</h3>
            @if (session()->has('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
              </div>
            @endif
              @if (session()->has('error'))
                  <div class="alert bg-danger text-white">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
                  </div>
              @endif
            <form action="{{ route('auth/cekLogin') }}" method="POST">
                @csrf
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email')
                  is-invalid
                @enderror" placeholder="Masukkan email">
                <small class="text-danger">
                    @error('email')
                        {{ $message }}
                    @enderror
                </small>
              </div>

              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password')
                  is-invalid
                @enderror" placeholder="Masukkan password">
                <small class="text-danger">
                    @error('password')
                        {{ $message }}
                    @enderror
                </small>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-custom text-white">Masuk</button>
              </div>
            </form>

            <div class="text-center mt-3">
              <small>Belum punya akun? <a href="{{ route('auth/register') }}">Daftar</a></small>
            </div>

          </div>

        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>