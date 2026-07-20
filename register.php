<?php  
include('includes/header.php');

if(isset($_SESSION['auth'])){
    $_SESSION['message'] = "You are already logged in!";
    header('Location: index.php');
    exit();
}
?>

<div class="min-vh-100 d-flex align-items-center justify-content-center m-4 fade-in">
  <div class="col-md-6 col-lg-5">
    <!-- Flash Message -->
    <?php if(isset($_SESSION['message'])): ?>
      <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Hey!</strong> <?= $_SESSION['message']; ?>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- Registration Card -->
    <div class="card border-0 shadow-lg rounded-4">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <div class="bg-primary-custom text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
               style="width:70px; height:70px;">
            <i class="bi bi-person-plus-fill fs-2"></i>
          </div>
          <h4 class="fw-bold text-primary-custom mt-3">Create Your Account</h4>
          <p class="text-muted mb-0">Join us and start shopping now!</p>
        </div>

        <form action="functions/authcode.php" method="POST" class="needs-validation" novalidate>
          <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-fill text-primary-custom"></i></span>
              <input type="text" name="name" class="form-control border-start-0" placeholder="Enter your name" required>
              <div class="invalid-feedback">Name is required.</div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Phone</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone-fill text-primary-custom"></i></span>
              <input type="number" name="phone" class="form-control border-start-0" placeholder="Enter your phone" required>
              <div class="invalid-feedback">Phone number is required.</div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope-fill text-primary-custom"></i></span>
              <input type="email" name="email" class="form-control border-start-0" placeholder="Enter your email" required>
              <div class="invalid-feedback">Valid email is required.</div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-primary-custom"></i></span>
              <input type="password" name="password" class="form-control border-start-0" placeholder="Enter password" required>
              <div class="invalid-feedback">Password is required.</div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Confirm Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-check text-primary-custom"></i></span>
              <input type="password" name="confirmPassword" class="form-control border-start-0" placeholder="Confirm password" required>
              <div class="invalid-feedback">Please confirm your password.</div>
            </div>
          </div>

          <div class="d-grid mt-4">
            <button type="submit" name="register_btn" class="btn btn-primary-custom text-white fw-semibold shadow-sm py-2">
              <i class="bi bi-person-plus-fill me-1"></i> Register
            </button>
          </div>
        </form>

        <hr class="my-4">
        <div class="text-center">
          <p class="text-muted small mb-0">Already have an account?</p>
          <a href="login.php" class="text-decoration-none fw-semibold text-primary-custom">Login here</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Bootstrap validation
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>

<?php include('includes/footer.php'); ?>
