<?php 
session_start();
include('includes/header.php');
require_once 'functions/userfunctions.php';
?>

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
          <i class="bi bi-heart-fill me-1 text-primary-custom"></i> Wishlist
        </li>
      </ol>
    </nav>
  </div>
</div>

<div class="py-2 mb-5 fade-in">
  <div class="container">
    <div class="text-start mb-5">
      <h1 class="fw-bold text-primary-custom">My Wishlist</h1>
      <p class="text-muted">All your favorite products in one place</p>
      <div class="" style="width: 350px; height: 4px; background: var(--gradient-primary); border-radius: 10px;"></div>
    </div>

    <div class="row g-4">
        <?php
        $related_product = getWishlistItems(); 

        if(mysqli_num_rows($related_product) > 0){
            while($item = mysqli_fetch_assoc($related_product)){ ?>
                <div class="col-sm-6 col-md-4 col-lg-3" id="wishlist-card-<?= $item['wid']; ?>">
                    <div class="card card-custom product-card h-100 shadow-sm border-0">
                        <div class="position-relative">
                            <a href="product-view.php?product=<?= $item['slug']; ?>">
                                <img src="uploads/<?= $item['image']; ?>" alt="<?= $item['name']; ?>" class="card-img-top card-image rounded-top">
                            </a>
                            <?php if($item['trending']){ ?>
                                <span class="product-badge">🔥 Trending</span>
                            <?php } ?>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h6 class="fw-bold"><?= $item['name']; ?></h6>
                                    <p class="text-primary-custom mb-1">$<?= $item['selling_price']; ?></p>
                                </div>
                                <div class="col-md-6 text-end">
                                    <button class="btn btn-sm btn-danger shadow-sm hover-scale wishlistDeleteBtn"
                                        data-wishlist-id="<?= $item['wid']; ?>" >
                                        <i class="bi bi-heartbreak-fill"></i> 
                                    </button>
                                </div>
                            </div>
                            <a href="product-view.php?product=<?= $item['slug']; ?>" class="btn btn-sm btn-primary-custom text-white w-100">View Product</a>
                        </div>
                    </div>
                </div>
        <?php } 
        } else {
            echo '<div class="col-12 text-center text-muted">Your wishlist is empty.</div>';
        }
      ?>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
