<?php
$pageTitle   = 'Log In';
$currentPage = 'login.php';
require_once 'header.php';
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="panel-white px-4 py-5 p-lg-5">
      <div class="page-intro mb-5">
        <h1>Welcome back</h1>
        <p>Log in to manage your bookings and membership. Your next adventure is waiting.</p>
      </div>

      <form class="needs-validation form-rza" novalidate>
        <div class="mb-4">
          <label for="loginEmail" class="form-label">Email address</label>
          <div class="field-icon">
            <input type="email" class="form-control" id="loginEmail" autocomplete="email" placeholder="you@example.com" required>
            <i class="bi bi-envelope" aria-hidden="true"></i>
            <div class="invalid-feedback">Enter your email address.</div>
          </div>
        </div>
        <div class="mb-4">
          <label for="loginPassword" class="form-label">Password</label>
          <div class="field-icon">
            <input type="password" class="form-control" id="loginPassword" autocomplete="current-password" placeholder="Enter your password" required>
            <button type="button" class="pw-toggle" aria-label="Show password"><i class="bi bi-eye-slash" aria-hidden="true"></i></button>
            <div class="invalid-feedback">Enter your password.</div>
          </div>
        </div>
        <p class="fs-5 mb-5"><a href="#">Forgot your password?</a></p>

        <div class="text-center">
          <button type="submit" class="btn btn-teal btn-wide">Log In</button>
          <p class="fs-5 mt-3 mb-0"><a href="register.php">New to the zoo? Create an account</a></p>
        </div>
      </form>

      <!-- Info box -->
      <div class="info-box mx-auto mt-5 mb-lg-5" style="max-width: 48rem;">
        <h2>More memories, less planning</h2>
        <p>Find your visit details, keep track of your membership and get ready for another day of discovery.</p>
      </div>
    </div>
  </main>

<?php require_once 'footer.php'; ?>
