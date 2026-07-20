<?php
require_once __DIR__ . '/../config/dbcon.php';
require_once __DIR__ . '/../functions/userfunctions.php';
?>


<!-- Custom JS -->
<script src="/phpecom/assets/js/custom.js" defer></script>
    

<nav class="navbar navbar-expand-lg navbar-custom shadow-sm sticky-top">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <div class="logo-gradient">P</div>
      <span class="brand-text">PHPEcom</span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <div class="position-relative mx-auto" style="max-width:600px;">
          <div class="input-group shadow-sm rounded-pill overflow-hidden" style="height:40px; width:400px">
            <input type="text" class="form-control border-0 ps-3 fs-6" id="search" 
                placeholder="Search for products, brands and more..." 
                style="height:40px;">

            <button class="btn btn-light px-4" type="button" style="height:40px;">
              <i class="bi bi-search text-primary-custom fs-5"></i>
            </button>
          </div>
          <div id="searchResults" 
              class="bg-white shadow rounded mt-1 position-absolute w-100"
              style="z-index: 9999; display:none; max-height:350px; overflow-y:auto;"></div>
        </div>


      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link fs-6 fw-semibold" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fs-6 fw-semibold" href="categories.php">Collections</a>
        </li>

        <?php if(isset($_SESSION['auth'])): ?>
          <li class="nav-item position-relative">
            <a class="nav-link fs-5" href="wishlist.php">
              <i class="bi bi-heart"></i>
              <?php
              $userId = $_SESSION['auth_user']['user_id'] ?? null;
              if($userId){
                $wishlistCount = getWishlistCounter($userId);
                if($wishlistCount > 0){ ?>
                  <span class="cart-badge"><?= $wishlistCount; ?></span>
              <?php }} ?>
            </a>
          </li>

          <li class="nav-item position-relative ms-2">
            <a class="nav-link fs-5" href="cart.php">
              <i class="bi bi-cart"></i>
              <?php
              if($userId){
                $cartCount = getCartCounter($userId);
                if($cartCount > 0){ ?>
                  <span class="cart-badge"><?= $cartCount; ?></span>
              <?php }} ?>
            </a>
          </li>

          <li class="nav-item dropdown ms-3">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" 
               data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle fs-5 me-1"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <li><a class="dropdown-item" href="my-orders.php">My Orders</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
            </ul>
          </li>

        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link fs-6 fw-semibold" href="register.php">Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-6 fw-semibold" href="login.php">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
