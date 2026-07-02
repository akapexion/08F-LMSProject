<?php
include("config/db_connection.php");
if(isset($_POST['register'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  $insert_query = "INSERT INTO registrations(name, email, password) VALUES('$name', '$email', '$password')";

  $execute = mysqli_query($connection_ref, $insert_query);

  echo "<script>
    location.assign('login.php');
  </script>";
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD authentication page">
  <title>Register | adminHMD</title>

  <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="./assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body class="auth-body">
  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>
  <main class="auth-page">
    <section class="auth-card">
      <a class="auth-brand" href="index.html"><span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span><span><strong>adminHMD</strong><small>Create your adminHMD account.</small></span></a>
      <div class="auth-visual"><img src="./assets/images/png/dasher-ui-bootstrap-5.jpg" alt="adminHMD dashboard interface"></div>
      <form class="needs-validation" novalidate method="POST">
        <div class="mb-4">
          <p class="eyebrow mb-1">Secure Access</p>
          <h1 class="h3 mb-1">Register</h1>
          <p class="text-muted mb-0">Create your adminHMD account.</p>
        </div>
        <div class="mb-3">
          
        <label class="form-label" for="registerName">Full name</label>
        
        <input class="form-control" id="registerName" type="text" name="name" required>
        <div class="invalid-feedback">Full name is required.</div>
      </div>
        <div class="mb-3">
          <label class="form-label" for="registerEmail">Email address</label>
          <input class="form-control" id="registerEmail" type="email" name="email" required>
          <div class="invalid-feedback">Enter a valid email.</div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="registerPassword">Password</label>
          <input class="form-control" id="registerPassword" name="password" type="password" minlength="6" required>
          <div class="invalid-feedback">Password must be at least 6 characters.</div></div>
        <button name="register" class="btn btn-primary w-100" type="submit">
          <i class="bi bi-person-plus" aria-hidden="true">

          </i> Create Account</button>
      </form>
      
      <div class="auth-footer">Already have an account? <a href="login.php">Sign in</a></div>
    </section>
  </main>

  <script src="./assets/js/bootstrap.bundle.min.js"></script>
  <script src="./assets/js/main.js"></script>
</body>
</html>
