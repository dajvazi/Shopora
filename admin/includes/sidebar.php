<?php 

  $page = substr($_SERVER['SCRIPT_NAME'], strrpos($_SERVER['SCRIPT_NAME'],"/") +1);

?>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
  <div class="sidenav-header text-center">
    <a class="navbar-brand m-0" href="https://demos.creative-tim.com/material-dashboard/pages/dashboard" target="_blank">
      <span class="ms-1 font-weight-bold text-white">PHP Ecom</span>
    </a>
  </div>
  <hr class="horizontal light mt-0 mb-2">
  <div class="collapse navbar-collapse w-auto max-height-vh-100" id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link text-white <?= $page =="index.php"? 'active bg-gradient-primary':''; ?>" href="../admin/index.php">
          <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="bi bi-house-door-fill fs-5"></i>
          </div>
          <span class="nav-link-text ms-1">Home page</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white <?= $page =="add-category.php"? 'active bg-gradient-primary':''; ?> " href="../admin/add-category.php">
          <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="bi bi-table fs-5"></i>
          </div>
          <span class="nav-link-text ms-1">Add Category</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white <?= $page =="add-products.php"? 'active bg-gradient-primary':''; ?>" href="../admin/add-products.php">
          <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="bi bi-table fs-5"></i>
          </div>
          <span class="nav-link-text ms-1">Add Products</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white <?= $page =="orders.php"? 'active bg-gradient-primary':''; ?>" href="../admin/orders.php">
          <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="bi bi-table fs-5"></i>
          </div>
          <span class="nav-link-text ms-1">Orders</span>
        </a>
      </li>
    </ul>
  </div>
  <div class="sidenav-footer position-absolute w-100 bottom-0">
    <div class="mx-3">
      <a class="btn bg-gradient-primary mt-4 w-100" href="../logout.php" type="button">Logout</a>
    </div>
  </div>
</aside>
