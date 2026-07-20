<?php  
session_start();
include('includes/header.php');

if(isset($_SESSION['auth'])){
    $_SESSION['message'] = "You are already logged in!";
    header('Location: index.php');
    exit();
}
?>

<div class="min-vh-100 d-flex align-items-center justify-content-center fade-in">
  <div class="col-md-5 col-lg-4">
    <!-- Flash Message -->
    <?php if(isset($_SESSION['message'])): ?>
      <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Hey!</strong> <?= $_SESSION['message']; ?>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- Login Card -->
    <div class="card border-0 shadow-lg rounded-4">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <div class="bg-primary-custom text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
               style="width:70px; height:70px;">
            <i class="bi bi-person-fill fs-2"></i>
          </div>
          <h4 class="fw-bold text-primary-custom mt-3">Welcome Back!</h4>
          <p class="text-muted mb-0">Login to continue shopping</p>
        </div>

        <form action="functions/authcode.php" method="POST" class="needs-validation" novalidate>
          <div class="mb-3">
            <label class="form-label fw-semibold">Email address</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope-fill text-primary-custom"></i></span>
              <input type="email" name="email" class="form-control border-start-0" placeholder="Enter your email" required>
              <div class="invalid-feedback">Please enter a valid email.</div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-primary-custom"></i></span>
              <input type="password" name="password" class="form-control border-start-0" placeholder="Enter your password" required>
              <div class="invalid-feedback">Password is required.</div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <input type="checkbox" id="remember" class="form-check-input me-1">
              <label for="remember" class="form-check-label small text-muted">Remember me</label>
            </div>
          </div>

          <div class="d-grid">
            <button type="submit" name="login_btn" class="btn btn-primary-custom text-white fw-semibold shadow-sm py-2">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </button>
          </div>
        </form>

        <hr class="my-4">
        <div class="text-center">
          <p class="text-muted small mb-0">Don't have an account?</p>
          <a href="register.php" class="text-decoration-none fw-semibold text-primary-custom">Create one here</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Bootstrap validation (optional)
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
