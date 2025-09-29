<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Boardi | Password Recovery</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="http://127.0.0.1:8000/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="http://127.0.0.1:8000/AdminLTE-3.2.0/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="http://127.0.0.1:8000/AdminLTE-3.2.0/dist/css/adminlte.min.css">
  
  <style>
    body.login-page {
      background-image: url('http://127.0.0.1:8000/images/backgroundphoto.avif');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
    }

    body.login-page::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 0;
    }

    .login-box, .card {
      position: relative;
      z-index: 1;
    }
    
    .card {
      border-radius: 15px;
      overflow: hidden;
    }
    
    .step-indicator {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }
    .step {
      display: flex;
      align-items: center;
      color: #000; /* Changed to black */
    }
    .step-number {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background-color: rgba(0,0,0,0.1); /* Lighter background for black text */
      color: #000; /* Changed to black */
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 10px;
      font-weight: bold;
    }
    .step.active .step-number {
      background-color: #007bff;
      color: #fff; /* Keep white text on blue background */
    }
    .step-line {
      width: 50px;
      height: 2px;
      background-color: rgba(0,0,0,0.3); /* Darker line for black text */
      margin: 0 10px;
    }
    .step.active .step-line {
      background-color: #007bff;
    }
    .step-content {
      display: none;
    }
    .step-content.active {
      display: block;
    }
    .password-requirements {
      font-size: 0.85rem;
      color: #000; /* Changed to black */
      margin-top: 5px;
    }
    .login-logo a {
      color: #000; /* Changed to black */
      text-shadow: 1px 1px 3px rgba(255,255,255,0.5); /* White shadow for contrast */
    }
    .login-card-body {
      background-color: rgba(255,255,255,0.9); /* More opaque white background */
      backdrop-filter: blur(5px);
    }
    .login-box-msg {
      color: #000 !important; /* Changed to black */
      margin: 0 0 1rem;
    }
    .form-control, .input-group-text {
      color: #000 !important; /* Changed to black */
    }
    .form-control {
      background-color: rgba(255,255,255,0.8);
      border: 1px solid rgba(0,0,0,0.3); /* Darker border */
    }
    .form-control::placeholder {
      color: rgba(0,0,0,0.6); /* Darker placeholder */
    }
    .form-control:focus {
      background-color: rgba(255,255,255,0.9);
      border-color: #007bff;
      color: #000;
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    .input-group-text {
      background-color: rgba(255,255,255,0.8);
      border: 1px solid rgba(0,0,0,0.3); /* Darker border */
      color: #000 !important; /* Changed to black */
    }
    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }
    .btn-primary:hover {
      background-color: #0069d9;
      border-color: #0062cc;
    }
    .btn-secondary {
      background-color: #6c757d;
      border-color: #6c757d;
    }
    .btn-secondary:hover {
      background-color: #5a6268;
      border-color: #545b62;
    }
    a {
      color: rgba(0,0,0,0.8); /* Changed to black */
    }
    a:hover {
      color: #000; /* Solid black on hover */
      text-decoration: none;
    }
    .alert {
      background-color: rgba(255,255,255,0.9);
      border: 1px solid rgba(0,0,0,0.3);
      color: #000; /* Changed to black */
    }
    /* Fix text visibility */
    .card-body {
      color: #000; /* Changed to black */
    }
    .input-group {
      margin-bottom: 1rem;
    }
    .icheck-primary label {
      color: #000 !important; /* Changed to black */
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>BoardingHouse</b>Finder</a>
  </div>
  
  <div class="card">
    <div class="card-body login-card-body">
      <!-- Step Indicator -->
      <div class="step-indicator">
        <div class="step active" id="step1-indicator">
          <div class="step-number">1</div>
          <div>Request</div>
        </div>
        <div class="step-line"></div>
        <div class="step" id="step2-indicator">
          <div class="step-number">2</div>
          <div>Reset</div>
        </div>
      </div>
      
      <!-- Step 1: Request Password Reset -->
      <div class="step-content active" id="step1-content">
        <p class="login-box-msg">You forgot your password? Here you can easily retrieve a new password.</p>

        <form id="request-form">
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" id="email" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Request new password</button>
            </div>
          </div>
        </form>

        <div class="row mt-3">
          <div class="col-12">
            <a href="{{ route('login') }}" class="btn btn-secondary btn-block">Cancel</a>
          </div>
        </div>
      </div>
      
      <!-- Step 2: Reset Password -->
      <div class="step-content" id="step2-content">
        <p class="login-box-msg">You are only one step away from your new password. Recover your password now.</p>
        
        <form id="reset-form">
          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Password" id="password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="password-requirements">
            Password must be at least 8 characters long and contain at least one number and one special character.
          </div>
          
          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Confirm Password" id="confirm-password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Change password</button>
            </div>
          </div>
        </form>

        <div class="row mt-3">
          <div class="col-12">
            <a href="{{ route('login') }}" class="btn btn-secondary btn-block">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="http://127.0.0.1:8000/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="http://127.0.0.1:8000/AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="http://127.0.0.1:8000/AdminLTE-3.2.0/dist/js/adminlte.min.js"></script>

<script>
  $(document).ready(function() {
    // Handle step 1 form submission
    $('#request-form').on('submit', function(e) {
      e.preventDefault();
      
      // In a real application, you would send an AJAX request here
      // For this demo, we'll just simulate a successful request
      
      // Show success message
      $('.login-box-msg').html('<div class="alert alert-success">Password reset email sent! Check your inbox.</div>');
      
      // Move to step 2 after a short delay
      setTimeout(function() {
        // Update step indicator
        $('#step1-indicator').removeClass('active');
        $('#step2-indicator').addClass('active');
        
        // Update content
        $('#step1-content').removeClass('active');
        $('#step2-content').addClass('active');
        
        // Update message
        $('.login-box-msg').html('You are only one step away from your new password. Recover your password now.');
      }, 2000);
    });
    
    // Handle step 2 form submission
    $('#reset-form').on('submit', function(e) {
      e.preventDefault();
      
      const password = $('#password').val();
      const confirmPassword = $('#confirm-password').val();
      
      // Basic validation
      if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return;
      }
      
      if (password.length < 8) {
        alert('Password must be at least 8 characters long!');
        return;
      }
      
      // In a real application, you would send an AJAX request here
      // For this demo, we'll just show a success message
      
      $('.login-box-msg').html('<div class="alert alert-success">Password successfully changed! You can now login with your new password.</div>');
      
      // Redirect to login page after a delay
      setTimeout(function() {
        window.location.href = '{{ route('login') }}';
      }, 3000);
    });
  });
</script>
</body>
</html>