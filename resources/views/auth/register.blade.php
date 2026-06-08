<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register Dokter</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  {{-- cdn fontawesome --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #0c523c);
      height: 100vh;
    }

    .register-card {
      border-radius: 20px;
      overflow: hidden;
    }

    .left-side {
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
      url('https://images.unsplash.com/photo-1579684385127-1ef15d508118') no-repeat center;
      background-size: cover;
      color: white;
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

    .form-control:focus {
      box-shadow: none;
      border-color: #43cea2;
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
    <div class="col-lg-10">
      <div class="card register-card shadow-lg">
        <div class="row g-0">

          <!-- Kiri -->
          <div class="col-md-6 d-none d-md-block left-side">
            <div class="left-content">
              <i class="bi bi-heart-pulse-fill"></i>
              <h2>Selamat Datang</h2>
              <p>Bergabunglah dengan sistem layanan kesehatan kami untuk pengalaman yang lebih baik.</p>
            </div>
          </div>

          <!-- Kanan -->
          <div class="col-md-6 p-4">
            <h3 class="text-center mb-4">Register</h3>
            @if (session('success'))
              <div class="alert alert-success">
                  <i class="fas fa-check-circle"></i> {{ session('success') }}
              </div>
            @endif
            <form action="{{ route('auth/registerStore') }}" method="POST">
                @csrf
              
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control @error('name')
                  is-invalid
                @enderror" value="{{ old('name') }}" placeholder="Masukkan email">
                <small class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </small>
              </div>
              <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control @error('email')
                    is-invalid
                @enderror" value="{{ old('email') }}" placeholder="Masukkan email">
                <small class="text-danger">
                    @error('email')
                        {{ $message }}
                    @enderror
                </small>
              </div>

              <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control @error('password')
                  is-invalid
                @enderror" value="{{ old('password') }}" placeholder="Masukkan password">
                <small class="text-danger">
                    @error('password')
                        {{ $message }}
                    @enderror
                </small>
              </div>

              <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="cpassword" value="{{ old('cpassword') }}" class="form-control @error('cpassword')
                  is-invalid
                @enderror" placeholder="Ulangi password">
                <small class="text-danger">
                  @error('cpassword')
                      {{ $message }}
                  @enderror
                </small>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-custom text-white">Daftar</button>
              </div>
            </form>

            <div class="text-center mt-3">
              <small>Sudah punya akun? <a href="{{ route('auth/login') }}">Login</a></small>
            </div>

          </div>

        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>