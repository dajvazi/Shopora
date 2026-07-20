<?php 
session_start();
include('includes/header.php');
require_once 'functions/userfunctions.php';

?>

<?php
if(isset($_GET['product'])){
    $product_slug = $_GET['product'];
    $product_data = getSlugActive("products",$product_slug);
    $product = mysqli_fetch_array($product_data);

    if($product){
?>
<!-- Breadcrumb -->
<div class="breadcrumb-section py-4 bg-light border-bottom fade-in">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 align-items-center">
        <li class="breadcrumb-item">
          <a href="index.php" class="text-primary-custom text-decoration-none d-flex align-items-center">
            <i class="bi bi-house-door-fill me-1"></i> Home
          </a>
        </li>
        <li class="breadcrumb-item">
          <a href="categories.php" class="text-primary-custom text-decoration-none d-flex align-items-center">
            <i class="bi bi-grid-fill me-1"></i> Collections
          </a>
        </li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
          <?= $product['name']; ?>
        </li>
      </ol>
    </nav>
  </div>
</div>

<div class="py-5 fade-in">
  <div class="container">
    <div class="row g-5 align-items-start">

      <!-- Product Image -->
      <div class="col-lg-5">
        <div class="position-relative card card-custom shadow-sm overflow-hidden">
          <img src="uploads/<?= $product['image'];?>" 
               alt="<?= $product['name'];?>" 
               class="card-img-top card-image rounded-top">
          <?php if($product['trending']){ ?>
            <span class="product-badge">🔥 Trending</span>
          <?php } ?>
        </div>
      </div>

      <!-- Product Info -->
      <div class="col-lg-7">
        <div class="card card-custom shadow-sm p-4">
          <h2 class="fw-bold text-primary-custom"><?= $product['name']; ?></h2>
          <p class="text-muted"><?= $product['small_description']; ?></p>
          <div class="d-flex gap-3 mb-3 align-items-baseline">
            <span class="price-current">$<?= $product['selling_price']; ?></span>
            <?php if($product['original_price'] > $product['selling_price']){ ?>
              <span class="price-original">$<?= $product['original_price']; ?></span>
            <?php } ?>
          </div>

          <div class="mb-3">
            <label class="fw-semibold">Quantity</label>
            <input type="number" class="form-control w-25 inputQty" min="<?= $product['qty'] == 0 ? 0 : 1; ?>" max="<?= $product['qty']; ?>" value="<?= $product['qty'] == 0 ? 0 : 1; ?>" onkeydown="return false;">
            <small class="text-warning">Currently in stock: <?= $product['qty']; ?></small>
          </div>

          <div class="d-flex gap-3 mb-4">
            <button class="btn btn-primary-custom text-white addToCartBtn" value="<?= $product['id']; ?>">
              <i class="bi bi-cart me-2"></i> Add to Cart
            </button>
            <button class="btn btn-outline-danger addToWishlistBtn" value="<?= $product['id']; ?>">
              <i class="bi bi-heart-fill me-2"></i> Add to Wishlist
            </button>
          </div>

          <div>
            <h5 class="fw-semibold">Product Description</h5>
            <p class="text-muted"><?= $product['description']; ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    <div class="mt-5">
      <h3 class="fw-bold mb-4 text-primary-custom">You may also like</h3>
      <div class="row g-4">
        <?php
        $category_id = $product['category_id'];
        $current_id = $product['id'];
        $related_products = getRelatedProd($category_id, $current_id);

        if(mysqli_num_rows($related_products) > 0){
          while($related = mysqli_fetch_assoc($related_products)){ ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
              <div class="card card-custom product-card h-100 shadow-sm border-0">
                <div class="position-relative">
                  <a href="product-view.php?product=<?= $related['slug']; ?>">
                    <img src="uploads/<?= $related['image']; ?>" alt="<?= $related['name']; ?>" class="card-img-top card-image rounded-top">
                  </a>
                  <?php if($related['trending']){ ?>
                    <span class="product-badge">🔥 Trending</span>
                  <?php } ?>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="fw-bold"><?= $related['name']; ?></h6>
                            <p class="text-primary-custom mb-1">$<?= $related['selling_price']; ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-sm btn-outline-danger shadow-sm hover-scale addToWishlistBtn" value="<?= $related['id']; ?>">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                        </div>
                    </div>
                    <a href="product-view.php?product=<?= $related['slug']; ?>" class="btn btn-sm btn-primary-custom text-white w-100">View Product</a>
                </div>
              </div>
            </div>
        <?php } } else {
          echo '<div class="col-12 text-center text-muted">No related products found.</div>';
        } ?>
      </div>
    </div>

<?php
    } else {
        echo "<div class='container py-5 text-center'><h4 class='text-danger'>Product not found!</h4></div>";
    }
} else {
    echo "<div class='container py-5 text-center'><h4 class='text-warning'>Something went wrong!</h4></div>";
}

include('includes/footer.php'); 
?>
