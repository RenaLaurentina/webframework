<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>Register Pengguna</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">

    <div class="card-header text-center">
      <a href="{{ url('/') }}" class="h1"><b>Admin</b>LTE</a>
    </div>

    <div class="card-body">
      <p class="login-box-msg">Daftar pengguna baru</p>

      <form action="{{ url('register') }}" method="POST" id="form-register">
        @csrf

        <!-- LEVEL -->
        <div class="input-group mb-3">
          <select class="form-control" name="level_id" id="level_id" required>
            <option value="">- Pilih Level -</option>
            @foreach ($level as $l)
              <option value="{{ $l->level_id }}">{{ $l->level_nama }}</option>
            @endforeach
          </select>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-layer-group"></span></div>
          </div>
        </div>

        <!-- USERNAME -->
        <div class="input-group mb-3">
          <input type="text" name="username" id="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>

        <!-- NAMA -->
        <div class="input-group mb-3">
          <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Lengkap" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-id-card"></span></div>
          </div>
        </div>

        <!-- PASSWORD -->
        <div class="input-group mb-3">
          <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>

        <!-- PASSWORD CONFIRMATION (WAJIB) -->
        <div class="input-group mb-3">
          <input type="password" name="password_confirmation" id="password_confirmation"
                 class="form-control" placeholder="Ulangi Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Register</button>
          </div>
        </div>

        <br>
        <a href="{{ url('login') }}" class="text-center">Sudah punya akun? Login</a>
      </form>
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

<script>
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
    'Accept': 'application/json' // 🔥 INI KUNCI UTAMA
  }
});

$(document).ready(function () {
  $('#form-register').validate({
    rules: {
      level_id: { required: true },
      username: { required: true, minlength: 4, maxlength: 20 },
      nama: { required: true, maxlength: 100 },
      password: { required: true, minlength: 5 },
      password_confirmation: {
        required: true,
        equalTo: '#password'
      }
    },
    submitHandler: function (form) {
      $.ajax({
        url: form.action,
        type: 'POST',
        data: $(form).serialize(),
        success: function (response) {
          if (response.status) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: response.message
            }).then(() => {
              window.location.href = response.redirect;
            });
          } else {
            Swal.fire('Gagal', response.message, 'error');
          }
        },
        error: function (xhr) {
          Swal.fire('Error', 'Registrasi gagal (422 / validasi)', 'error');
        }
      });
      return false;
    }
  });
});
</script>

</body>
</html>