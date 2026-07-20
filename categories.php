<?php 
    session_start();
    include('includes/header.php');
    require_once 'functions/userfunctions.php';
?>

<div class="breadcrumb-section py-4 bg-light fade-in">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 align-items-center">
        <li class="breadcrumb-item">
          <a href="index.php" class="text-decoration-none d-flex align-items-center text-primary-custom">
            <i class="bi bi-house-door-fill me-1"></i> Home
          </a>
        </li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">
          <i class="bi bi-grid-fill me-1 text-primary-custom"></i> Collections
        </li>
      </ol>
    </nav>
  </div>
</div>

<section class="py-2">
    <div class="container">
        <div class="text-start mb-5 fade-in">
            <h1 class="fw-bold text-primary-custom">Our Collections</h1>
            <p class="text-muted">Discover categories tailored just for you</p>
            <div style="width:330px; height:3px; background:var(--primary-color); border-radius:4px;"></div>
        </div>
        
        <div class="row g-4">
            <?php 
                $categories = getAllActive("categories");

                if (mysqli_num_rows($categories) > 0) {
                    foreach ($categories as $item) {
                        ?>
                        <div class="col-6 col-md-4 col-lg-3 fade-in">
                            <a class="text-decoration-none text-dark" href="products.php?category=<?= $item['slug']; ?>">
                                <div class="card product-card h-100 hover-scale">
                                    <span class="product-badge">New</span>
                                    <img src="uploads/<?= $item['image']; ?>" 
                                         alt="<?= $item['name']; ?>" 
                                         class="card-img-top card-image rounded-top">
                                    <div class="card-body text-center">
                                        <h6 class="card-title fw-semibold mb-1"><?= $item['name']; ?></h6>
                                        <p class="text-muted small mb-0">Explore now</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="col-12 text-center text-muted">No data available</div>';
                }
            ?>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
