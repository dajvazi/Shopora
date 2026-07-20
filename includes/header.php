<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHPEcom</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- <link rel="stylesheet" href="assets/style/style.css"> -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="/phpecom/assets/js/custom.js" defer></script>
    
    <!-- Alertify Js -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css"/>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css"/> 

</head>
<style>
    
    :root {
        --primary-color: #8b5cf6;
        --primary-dark: #7c3aed;
        --primary-light: #a78bfa;
        --gradient-primary: linear-gradient(135deg, #8b5cf6, #a78bfa);
        --gradient-hero: linear-gradient(135deg, #8b5cf6, #c084fc);
        --shadow-elegant: 0 10px 30px -10px rgba(139, 92, 246, 0.3);
        --shadow-card: 0 4px 20px -4px rgba(0, 0, 0, 0.1);
        --shadow-glow: 0 0 40px rgba(167, 139, 250, 0.4);
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
    }
    
    .navbar-custom {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: var(--shadow-card);
    }
    
    .logo-gradient {
        background: var(--gradient-primary);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 14px;
    }
    
    .brand-text {
        color: var(--primary-color);
        font-weight: bold;
        font-size: 1.2rem;
        margin-left: 8px;
    }
    
    .cart-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .hero-section {
        background: var(--gradient-hero);
        min-height: 600px;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.2);
    }
    
    .hero-content {
        position: relative;
        z-index: 10;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: bold;
        color: white;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }
    
    .hero-subtitle {
        color: rgba(255, 255, 255, 0.8);
    }
    
    .hero-text {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 2rem;
    }
    
    .btn-hero-primary {
        background: white;
        color: var(--primary-color);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        box-shadow: var(--shadow-elegant);
        transition: all 0.3s ease;
    }
    
    .btn-hero-primary:hover {
        background: rgba(255, 255, 255, 0.9);
        transform: translateY(-2px);
    }
    
    .btn-hero-secondary {
        border: 2px solid white;
        color: white;
        background: transparent;
        padding: 10px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-hero-secondary:hover {
        background: white;
        color: var(--primary-color);
    }
    
    .hero-image {
        border-radius: 1rem;
        box-shadow: var(--shadow-glow);
        max-width: 100%;
        height: auto;
    }
    
    /* Animations */
    .fade-in {
        animation: fadeIn 0.8s ease-out;
    }
    
    .slide-in {
        animation: slideIn 0.8s ease-out;
    }
    
    .scale-in {
        animation: scaleIn 0.8s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    
    /* Card Styles */
    .card-custom {
        border: none;
        box-shadow: var(--shadow-card);
        transition: all 0.3s ease;
        background: linear-gradient(145deg, #ffffff, #f8fafc);
    }
    
    .card-custom:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-elegant);
    }
    
    .card-image {
        height: 250px;
        object-fit: cover;
    }
    
    .card-overlay {
        position: absolute;
        top: 0;
        right: 0;
        color: white;
        padding: 1rem;
    }
    
    /* Product Cards */
    .product-card {
        position: relative;
        overflow: hidden;
    }
    
    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: var(--primary-color);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        z-index: 5;
    }
    
    .wishlist-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 5;
    }
    
    .product-card:hover .wishlist-btn {
        opacity: 1;
    }
    
    .rating {
        color: #fbbf24;
    }
    
    .price-original {
        text-decoration: line-through;
        color: #6b7280;
        font-size: 14px;
    }
    
    .price-current {
        color: var(--primary-color);
        font-weight: bold;
        font-size: 18px;
    }
    
    /* Newsletter Section */
    .newsletter-section {
        background: var(--gradient-hero);
        color: white;
        padding: 80px 0;
    }
    
    .newsletter-input {
        border: none;
        padding: 12px 16px;
        border-radius: 8px;
        flex: 1;
    }
    
    .newsletter-btn {
        background: white;
        color: var(--primary-color);
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        margin-left: 8px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-text {
            font-size: 1rem;
        }
    }
    
    /* Utility Classes */
    .hover-scale {
        transition: transform 0.3s ease;
    }
    
    .hover-scale:hover {
        transform: scale(1.05);
    }
    
    .text-primary-custom {
        color: var(--primary-color);
    }
    
    .bg-primary-custom {
        background: var(--primary-color);
    }
    
    .btn-primary-custom {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .btn-primary-custom:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
    }
</style>
<body>
    <?php include('navbar.php') ?>