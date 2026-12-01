<?php
$pageTitle   = 'Sign Up';
$currentPage = 'register.php';
require_once 'header.php';
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="panel-white px-4 py-5 p-lg-5">
      <div class="page-intro mb-5">
        <h1>Join the adventure</h1>
        <p>Create your Riget Zoo Adventures account to keep your bookings and membership in one place.</p>
      </div>

      <form class="needs-validation form-rza pb-lg-5" novalidate>
        <div class="mb-4">
          <label for="fullName" class="form-label">Full name</label>
          <div class="field-icon">
            <input type="text" class="form-control" id="fullName" autocomplete="name" placeholder="Enter your full name" required>
            <i class="bi bi-person" aria-hidden="true"></i>
            <div class="invalid-feedback">Enter your name.</div>
          </div>
        </div>
        <div class="mb-4">
          <label for="regEmail" class="form-label">Email address</label>
          <div class="field-icon">
            <input type="email" class="form-control" id="regEmail" autocomplete="email" placeholder="you@example.com" required>
            <i class="bi bi-envelope" aria-hidden="true"></i>
            <div class="invalid-feedback">Enter a valid email address.</div>
          </div>
        </div>

        <div class="mb-4">
          <label for="regPassword" class="form-label">Password</label>
          <div class="field-icon">
            <input type="password" class="form-control" id="regPassword" autocomplete="new-password" placeholder="Create a password"
                   minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" aria-describedby="pwHelp" required>
            <button type="button" class="pw-toggle" aria-label="Show password"><i class="bi bi-eye-slash" aria-hidden="true"></i></button>
            <div class="invalid-feedback">Password does not meet the rules.</div>
          </div>
          <div id="pwHelp" class="form-text mt-2">Use at least 8 characters, including a letter and a number.</div>
        </div>
        <div class="mb-5">
          <label for="confirmPassword" class="form-label">Confirm password</label>
          <div class="field-icon">
            <input type="password" class="form-control" id="confirmPassword" autocomplete="new-password" placeholder="Enter your password again" required>
            <button type="button" class="pw-toggle" aria-label="Show password"><i class="bi bi-eye-slash" aria-hidden="true"></i></button>
            <div class="invalid-feedback">Passwords must match.</div>
          </div>
        </div>

        <p class="text-center mb-3">By creating an account, you agree to our <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a>.</p>
        <div class="text-center">
          <button type="submit" class="btn btn-teal btn-wide">Create account</button>
          <p class="fs-5 mt-3 mb-0"><a href="login.php">Already have an account? Log In</a></p>
        </div>
      </form>
    </div>
  </main>

<?php require_once 'footer.php'; ?>
