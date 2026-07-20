<?php 
    session_start();
    include('includes/header.php');
    require_once('functions/userfunctions.php');

    $categories = getActiveCategories();
    $trendingProducts = getTrendingProducts();
?>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-start fade-in">
                    <h1 class="hero-title">
                        Shop Everything<br>
                        <span class="hero-subtitle">You Need</span>
                    </h1>
                    <p class="hero-text">
                        Discover the latest in fashion, electronics, and lifestyle products. 
                        Your one-stop destination for modern living.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <button class="btn btn-hero-primary btn-lg">Shop Now</button>
                        <button class="btn btn-hero-secondary btn-lg">Browse Categories</button>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 scale-in">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                         alt="Modern lifestyle products showcase" class="hero-image img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5" style="background-color: #f8fafc;">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="display-4 fw-bold mb-3">Shop by Category</h2>
                <p class="lead text-muted">Explore our curated collections of products designed for modern living</p>
            </div>

            <div class="row g-4">
                <?php if(mysqli_num_rows($categories) > 0): ?>
                    <?php foreach($categories as $item): ?>
                        <div class="col-md-3 col-lg-3 slide-in">
                            <div class="card card-custom h-100 position-relative overflow-hidden ">
                                <a href="products.php?category=<?= $item['slug']; ?>" class="text-decoration-none">
                                    <img src="uploads/<?= $item['image']; ?>" 
                                        class="card-img-top card-image" 
                                        alt="<?= htmlspecialchars($item['name']); ?>">
                                    <div class="card-overlay">
                                        <small class="opacity-75"><?= htmlspecialchars($item['slug']); ?></small>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title"><?= htmlspecialchars($item['name']); ?></h5>
                                        <p class="card-text text-muted"><?= htmlspecialchars($item['description']); ?></p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No categories available right now.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    
    <!-- Featured Products -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="display-4 fw-bold mb-3">Trending Products</h2>
                <p class="lead text-muted">Top picks from our store this week</p>
            </div>

            <div class="row g-4">
                <?php if(mysqli_num_rows($trendingProducts) > 0): ?>
                    <?php foreach($trendingProducts as $prod): ?>
                        <div class="col-md-6 col-lg-3 scale-in">
                            <div class="card card-custom h-70 fs-6 product-card overflow-hidden">
                                <a href="product-view.php?product=<?= $prod['slug']; ?>" class="text-decoration-none">
                                    <?php if($prod['trending'] == '1'): ?>
                                        <div class="product-badge">🔥 Trending</div>
                                    <?php endif; ?>
                                    <img src="uploads/<?= $prod['image']; ?>" 
                                        class="card-img-top card-image" 
                                        alt="<?= htmlspecialchars($prod['name']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= htmlspecialchars($prod['name']); ?></h5>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="price-current">$<?= $prod['selling_price']; ?></span>
                                                <?php if($prod['original_price'] > $prod['selling_price']): ?>
                                                    <span class="price-original ms-2">$<?= $prod['original_price']; ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <button class="btn btn-outline-danger btn-sm addToWishlistBtn" value="<?= $prod['id']; ?>">
                                                <i class="bi bi-heart-fill"></i>
                                            </button>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No trending products available right now.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>


    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container text-center">
            <div class="row justify-content-center fade-in">
                <div class="col-lg-6">
                    <h2 class="display-4 fw-bold mb-3">Stay Updated</h2>
                    <p class="lead mb-4">Get the latest deals and new product announcements</p>
                    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                        <input type="email" class="newsletter-input" placeholder="Enter your email">
                        <button class="newsletter-btn">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="logo-gradient">E</div>
                        <span class="brand-text text-white">EcomShop</span>
                    </div>
                    <p class="text-light">Your trusted destination for modern lifestyle products. Quality, style, and innovation in every purchase.</p>
                </div>
                <div class="col-lg-2 col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">Shop</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Fashion</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Electronics</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Mobile</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Accessories</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Help Center</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Returns</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Shipping</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">Company</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">About Us</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Careers</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Privacy</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Terms</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">Follow Us</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 EcomShop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- <script>
        
        // Add to cart functionality
        document.querySelectorAll('.btn-primary-custom').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                cartItems++;
                updateCartCount();
                
                // Show success message (you can customize this)
                const toast = document.createElement('div');
                toast.className = 'position-fixed top-0 end-0 m-3 p-3 bg-success text-white rounded';
                toast.style.zIndex = '9999';
                toast.innerHTML = '<i class="bi bi-check-circle me-2"></i>Added to cart!';
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.remove();
                }, 3000);
            });
        });
        
        // Wishlist functionality
        document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const icon = this.querySelector('i');
                
                if (icon.classList.contains('bi-heart')) {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill');
                    this.style.color = '#dc3545';
                } else {
                    icon.classList.remove('bi-heart-fill');
                    icon.classList.add('bi-heart');
                    this.style.color = '';
                }
            });
        });
        
        // Newsletter subscription
        document.querySelector('.newsletter-btn').addEventListener('click', function() {
            const email = document.querySelector('.newsletter-input').value;
            
            if (email && email.includes('@')) {
                const toast = document.createElement('div');
                toast.className = 'position-fixed top-0 end-0 m-3 p-3 bg-success text-white rounded';
                toast.style.zIndex = '9999';
                toast.innerHTML = '<i class="bi bi-check-circle me-2"></i>Successfully subscribed!';
                document.body.appendChild(toast);
                
                document.querySelector('.newsletter-input').value = '';
                
                setTimeout(() => {
                    toast.remove();
                }, 3000);
            } else {
                const toast = document.createElement('div');
                toast.className = 'position-fixed top-0 end-0 m-3 p-3 bg-danger text-white rounded';
                toast.style.zIndex = '9999';
                toast.innerHTML = '<i class="bi bi-exclamation-circle me-2"></i>Please enter a valid email!';
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }
        });
        
        // Search functionality
        document.querySelector('.btn-outline-secondary').addEventListener('click', function() {
            const searchTerm = document.querySelector('input[placeholder*="Search"]').value;
            
            if (searchTerm.trim()) {
                const toast = document.createElement('div');
                toast.className = 'position-fixed top-0 end-0 m-3 p-3 bg-info text-white rounded';
                toast.style.zIndex = '9999';
                toast.innerHTML = `<i class="bi bi-search me-2"></i>Searching for: ${searchTerm}`;
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }
        });
        
        // Smooth scrolling for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);
        
        // Observe animated elements
        document.querySelectorAll('.fade-in, .slide-in, .scale-in').forEach(el => {
            el.style.animationPlayState = 'paused';
            observer.observe(el);
        });
    </script> -->
</body>
</html>
<?php  include('includes/footer.php');?>
