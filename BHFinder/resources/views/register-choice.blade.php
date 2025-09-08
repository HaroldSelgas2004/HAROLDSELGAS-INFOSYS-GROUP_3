<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BoardingHub | Registration</title>
 

  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/dist/css/adminlte.min.css') }}">
  <style>
  .card {
    border-radius: 15px;
    overflow: hidden;
  }
</style>

  <style>

    body.register-page {
      background-image: url('{{ asset('images/backgroundphoto.avif') }}');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
    }

    body.register-page::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5); /* dark overlay */
      z-index: 0;
    }

    .register-card-body {
      position: relative;
      z-index: 1;
      background: rgba(255,255,255,0.85); /* semi-transparent so background is visible */
    }

    .register-box {
      z-index: 1;
      position: relative;
    }
  </style>
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <a href="{{ route('login') }}"style="color: #222; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);"><b>BoardingHouse</b>Finder</a>
  </div>
  <div class="card">
    <div class="card-body register-card-body text-center">
      <p class="login-box-msg">Select your role to register</p>
      <div class="row">
        <div class="col-6">
          <a href="{{ url('/register/student') }}" class="btn btn-primary btn-block">Student</a>
        </div>
        <div class="col-6">
          <a href="{{ url('/register/landlord') }}" class="btn btn-success btn-block">Landlord</a>
        </div>
      </div>
      <p class="mt-3"><a href="{{ route('login') }}">Back to login</a></p>
    </div>
  </div>
</div>
</body>
</html>
