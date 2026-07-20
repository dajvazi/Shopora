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

<!-- ====== Breadcrumb ====== -->
<div class="bg-light border-bottom py-3 fade-in">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 align-items-center">
        <li class="breadcrumb-item">
          <a href="index.php" class="text-decoration-none text-primary-custom d-flex align-items-center">
            <i class="bi bi-house-door me-1"></i> Home
          </a>
        </li>
        <li class="breadcrumb-item active fw-semibold text-dark">
          <i class="bi bi-cart-check me-1 text-primary-custom"></i> My Cart
        </li>
      </ol>
    </nav>
  </div>
</div>

<!-- ====== Main Section ====== -->
<div class="container py-4 fade-in">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom py-3">
      <h5 class="mb-0 fw-bold text-primary-custom">
        <i class="bi bi-bag-check-fill me-2"></i> Your Shopping Cart
      </h5>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle text-center">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>Image</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="cart-body">
            <?php
              $carts = getCartItems();
              $grand_total = 0;

              if(mysqli_num_rows($carts) > 0){
                foreach ($carts as $item) {
                  $total = $item['selling_price'] * $item['prod_qty'];
                  $grand_total += $total;
                  ?>
                  <tr id="cart-row-<?= $item['cid']; ?>">
                    <td class="fw-semibold text-capitalize"><?= htmlspecialchars($item['name']); ?></td>
                    <td>
                      <img src="uploads/<?= htmlspecialchars($item['image']); ?>" 
                           width="80" height="80" 
                           class="rounded shadow-sm" 
                           alt="<?= htmlspecialchars($item['name']); ?>">
                    </td>
                    <td class="text-muted"><?= $item['selling_price']; ?>$</td>
                    <td>
                      <input type="number" 
                             class="qty-input form-control text-center w-50 mx-auto" 
                             data-cart-id="<?= $item['cid']; ?>" 
                             data-product-id="<?= $item['pid']; ?>" 
                             value="<?= $item['prod_qty']; ?>" 
                             min="1" 
                             max="<?= getProductQty('products', $item['pid']); ?>" 
                             onkeydown="return false;">
                    </td>
                    <td id="total-<?= $item['cid']; ?>" class="fw-semibold"><?= $total; ?>$</td>
                    <td>
                      <button class="delete-btn btn btn-outline-danger btn-sm px-3" data-cart-id="<?= $item['cid']; ?>">
                        <i class="bi bi-trash-fill"></i> Remove
                      </button>
                    </td>
                  </tr>
                <?php
                }
              } else {
                echo "<tr><td colspan='6' class='py-4 text-muted'>Your cart is empty</td></tr>";
              }
            ?>
          </tbody>
          <?php if($grand_total > 0): ?>
          <tfoot class="border-top">
            <tr>
              <th colspan="5" class="text-end fw-bold fs-6">Grand Total:</th>
              <th colspan="1" id="grand-total" class="fw-bold fs-6 text-success"><?= $grand_total; ?>$</th>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </div>

      <?php if($grand_total > 0): ?>
      <div class="d-flex justify-content-end mt-3">
        <a href="checkout.php" class="btn btn-primary-custom text-white px-4 py-2 fw-semibold">
          <i class="bi bi-credit-card me-1"></i> Proceed to Checkout
        </a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
        