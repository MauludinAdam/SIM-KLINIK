<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pendaftaran Pasien</title>

  {{-- link cdn font awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/custom.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #e3f2fd, #ffffff);
    }

    .hero-section {
      min-height: 100vh;
      display: flex;
      align-items: center;
    }

    .hero-title {
      font-size: 3rem;
      font-weight: bold;
      color: #0d6efd;
    }

    .hero-text {
      font-size: 1.1rem;
      color: #555;
    }

    .btn-daftar {
      padding: 14px 30px;
      font-size: 1.1rem;
      border-radius: 10px;
    }

    .hero-image {
      width: 100%;
      max-width: 500px;
    }

    .navbar-brand {
      font-weight: bold;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand text-primary" href="#">
        Klinik Sehat
      </a>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      {{-- <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="#">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Temukan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Buat Janji</a>
          </li>
        </ul>
      </div>
    </div> --}}
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        @if ($errors->any())
              <div class="alert bg-danger text-white">
                    <ul>
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif
        <!-- Text -->
        @if (session('success'))
            <div class="alert bg-success text-white">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        <div class="col-lg-6 text-center text-lg-start">
            <h1 class="text-primary hero-title">Selamat Datang Di Klinik Sehat !</h1>
          <p class="hero-text mt-3">
            Daftar berobat dengan mudah, cepat, dan tanpa antre.
            Klik tombol di bawah untuk melakukan pendaftaran pasien.
          </p>

          <button
            class="btn btn-primary btn-daftar mt-4"
            onclick="daftarPasien()"
          >
            <i class="fas fa-calendar"></i> Daftar Pasien
          </button>
          <a href="{{ route('queue') }}" class="btn btn-success mt-4 btn-daftar"><i class="fas fa-eye"></i> Lihat Antrian</a>
        </div>

        <!-- Image -->
        <div class="col-lg-6 text-center mt-5 mt-lg-0">
          <img
            src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png"
            alt="Pasien"
            class="hero-image"
          />
        </div>

      </div>
    </div>
  </section>

  <section class="container my-5 text-center p-3">
        <h2 class="fw-bold">Cara Menggunakan Klinik Sehat</h2>
        <div class="row justify-content-center mt-3">
            <div class="col-md-4">
                <div class="card p-4 text-align-center shadow-sm" style="align-items: center">
                    <i class="fa fa-user-plus text-success display-4"></i>
                    <h5 class="mt-3">Daftar</h5>
                    <p>Buat akun dengan mudah dan cepat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm" style="align-items: center">
                    <i class="fa fa-search text-primary display-4"></i>
                    <h5 class="mt-3">Temukan</h5>
                    <p>Cari dokter yang sesuai dengan kebutuhanmu.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm" style="align-items: center">
                    <i class="fa fa-calendar-check text-warning display-4"></i>
                    <h5 class="mt-3">Buat Janji</h5>
                    <p>Tentukan waktu konsultasi dengan mudah.</p>
                </div>
            </div>
        </div>
    </section>


  <!-- Modal -->
  <div
    class="modal fade" id="modalDaftar" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Pendaftaran Pasien</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form action="{{ route('patient.signup') }}" method="POST">
            @csrf
            <div class="mb-3 row">
                <label for="Name" class="col-sm-2 col-form-label">Name</label>
                <div class="col-sm-10">
                  <input type="text" name="name" class="form-control" placeholder="Enter Patient Name">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputAddress" class="col-sm-2 col-form-label">Address</label>
                <div class="col-sm-10">
                  <input type="text" name="address" class="form-control" id="addrees" placeholder="Enter Patient Address">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputBirthDate" class="col-sm-2 col-form-label">Birth Date</label>
                <div class="col-sm-10">
                  <input type="date" name="birth_date" class="form-control" id="birthDate" placeholder="Enter Patient Birth Date">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputNationalID" class="col-sm-2 col-form-label">National ID</label>
                <div class="col-sm-10">
                  <input type="number"  name="national_id" class="form-control" id="nationalID" placeholder="Enter Patient National ID">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputGender" class="col-sm-2 col-form-label">Gender</label>
                <div class="col-sm-10">
                  <select name="gender" id="gender" class="form-control">
                    <option selected disabled>--- Select Gender ---</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputphone" class="col-sm-2 col-form-label">Phone</label>
                <div class="col-sm-10">
                  <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter Patient Phone">
                </div>
            </div>
            
            <div class="mb-3 row">
                <label for="inputReligion" class="col-sm-2 col-form-label">Religion</label>
                <div class="col-sm-10">
                  <select name="religion" id="religion" class="form-control">
                    <option selected disabled>--- Select Religion ---</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Konghucu">Konghucu</option>
                  </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputEducation" class="col-sm-2 col-form-label">Education</label>
                <div class="col-sm-10">
                  <select name="education" id="education" class="form-control">
                    <option selected disabled>--- Select Education ---</option>
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA">SMA</option>
                    <option value="S1">D1</option>
                    <option value="S1">D2</option>
                    <option value="S1">D3</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                  </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputAccupaton" class="col-sm-2 col-form-label">Accupation</label>
                <div class="col-sm-10">
                  <select name="accupation" id="accupation" class="form-control">
                    <option selected disabled>--- Select Accupation ---</option>
                    <option value="Employed">Employed</option>
                    <option value="Unemployed">Unemployed</option>
                  </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputCoplaint" class="col-sm-2 col-form-label">Complaint</label>
                <div class="col-sm-10">
                  <textarea name="complaint" id="complaint" rows="3" class="form-control" placeholder="Enter Patient Complaint"></textarea>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="inputGender" class="col-sm-2 col-form-label">Doctor</label>
                <div class="col-sm-10">
                  <select name="doctor_id" id="doctor_id" class="form-control">
                    <option selected disabled>--- Select Doctor ---</option>
                      @foreach ($doctors as $doctor)
                          <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                      @endforeach
                  </select>
                </div>
                </div>
                <div class="text-end">
                  <button type="reset" class="btn btn-danger"><i class="fas fa-times"></i>Close</button>
                  <button type="button" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Previous Patient</button>
                  <button type="submit" class="btn btn-success"><i class="fas fa-right-to-bracket"></i> Register</button>
                </div>
            </div>
          </div>

          </form>
        </div>

      </div>
    </div>
  </div>

   <!-- Modal Konfirmasi -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Registration Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Queue Number:</strong> {{ session('queueNumber') }}</p>
                    <p><strong>Name:</strong> {{ session('nama') }}</p>
                    <p><strong>Registration Time:</strong> {{ session('timestamps') }}</p>
                    <p><strong>Estimated Arrival:</strong> {{ session('arrival_schedule') }}</p>
                    <p><strong>Examination Date:</strong> {{ session('examination_date') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var queueNumber = @json(session('queueNumber'));
            if (queueNumber) {
                var confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
                confirmationModal.show();
            }
        });
    </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Tampilkan modal
    function daftarPasien() {
      const modal = new bootstrap.Modal(
        document.getElementById("modalDaftar")
      );

      modal.show();
    }

    // Submit form
    document
      .getElementById("formPasien")
      .addEventListener("submit", function (e) {
        e.preventDefault();

        const nama = document.getElementById("nama").value;

        alert("Terima kasih, " + nama + "! Pendaftaran berhasil.");

        // Reset form
        this.reset();

        // Tutup modal
        const modalElement = document.getElementById("modalDaftar");
        const modalInstance = bootstrap.Modal.getInstance(modalElement);

        modalInstance.hide();
      });
  </script>

</body>
</html>