<?php
session_start();
include('config/dbcon.php');
include('includes/header.php'); 
require_once 'functions/userfunctions.php';
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/custom.js"></script>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css"/>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css"/> 

<style>
.qty {
  pointer-events: auto;  
  cursor: pointer;
  caret-color: transparent;
  user-select: none;    
}
.qty:focus {
  outline: none;
  box-shadow: none;
}
</style>

<!-- Breadcrumb -->
<div class="breadcrumb-section py-4 bg-light border-bottom fade-in">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 align-items-center">
        <li class="breadcrumb-item">
          <a href="index.php" class="text-decoration-none d-flex align-items-center text-primary-custom">
            <i class="bi bi-house-door-fill me-1"></i> Home
          </a>
        </li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
          <i class="bi bi-cash me-1 text-primary-custom"></i> Checkout
        </li>
      </ol>
    </nav>
  </div>
</div>

<div class="container mt-3 fade-in">
  <div class="card shadow-sm">
    <div class="card-body">
      <form action="functions/placeorder.php" method="POST">
        <div class="row">
          <div class="col-md-6">
            <h5 class="text-primary-custom">Personal Details</h5>
            <hr>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Name</label>
                <input type="text" name="name" placeholder="Enter your full name" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Email</label>
                <input type="email" name="email" placeholder="Enter your email" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Phone</label>
                <input type="text" name="phone" placeholder="Enter your phone number" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Postal Code</label>
                <input type="text" name="postalcode" placeholder="Enter your postal code" class="form-control" required>
              </div>
              <div class="col-md-12 mb-3">
                <label class="fw-bold">Address</label>
                <textarea name="address" rows="2" class="form-control" placeholder="Enter your full address" required></textarea>
              </div>
            </div>
          </div>

            <div class="col-md-6">
                <h5 class="text-primary-custom">All Products</h5>
                <hr>
                <?php
                    $carts = getCartItems();
                    $grand_total = 0;

                    if(mysqli_num_rows($carts) > 0){
                    echo '<div class="list-group">';
                    foreach ($carts as $item) {
                        $total = $item['selling_price'] * $item['prod_qty'];
                        $grand_total += $total;
                ?>
                <div class="list-group-item border rounded-3 mb-2 shadow-sm">
                    <div class="d-flex align-items-center">
                        <img src="uploads/<?= htmlspecialchars($item['image']); ?>" 
                            alt="<?= htmlspecialchars($item['name']); ?>" 
                            width="60" height="60" class="rounded me-3">
                        
                        <div class="flex-grow-1">
                        <h6 class="mb-1"><?= htmlspecialchars($item['name']); ?></h6>
                        <small class="text-muted">Price: <?= $item['selling_price']; ?>$</small>
                        </div>

                        <div class="text-end border border-2 rounded shadow-sm ">
                        <span class="badge bg-outline-primary text-primary-custom px-3 py-2">
                            <?= $item['prod_qty']; ?>x
                        </span>
                        </div>
                    </div>
                </div>
                <?php
                    }
                    echo '</div>';
                    } else {
                    echo "<p class='text-muted text-center'>No record found</p>";
                    }
                ?>

                <?php if($grand_total > 0): ?>
                  <div class="border border-2 rounded total-section mt-4 d-flex justify-content-between align-items-center py-2 px-3 shadow-sm">
                    <h6 class="fw-bold mb-0">Grand Total :</h6>
                    <span class="fs-5 fw-bold text-primary-custom"><?= $grand_total; ?>$</span>
                  </div>
                <?php endif; ?>
                <div class="mt-4 text-end">
                    <input type="hidden" id="payment_id" name="payment_mode" value="COD">
                    <button type="submit" name="placeOrderBtn" class="btn btn-primary-custom text-white px-4 w-100">Confirm and Place Order | COD</button>
                </div>
            </div>
      </form>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
