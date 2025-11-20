<?php
require_once 'includes/session.php';
$pageTitle = 'Home';
$products = getProducts();
$featuredProducts = array_filter($products, function($p) { return $p['featured']; });
$bestsellers = array_filter($products, function($p) { return $p['bestseller']; });
?>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Discover Your Beauty</h1>
            <p class="hero-subtitle">Explore 200,000+ products from 2,400+ brands</p>
            <a href="products.php" class="btn btn-primary">Shop Now</a>
        </div>
    </section>
    
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Shop by Category</h2>
            <div class="categories-grid">
                <a href="products.php?category=Makeup" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3>Makeup</h3>
                    <p>Lips, Eyes, Face & More</p>
                </a>
                
                <a href="products.php?category=Skincare" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <h3>Skincare</h3>
                    <p>Serums, Moisturizers & Cleansers</p>
                </a>
                
                <a href="products.php?category=Haircare" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-cut"></i>
                    </div>
                    <h3>Haircare</h3>
                    <p>Shampoos, Serums & Treatments</p>
                </a>
                
                <a href="products.php" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Wellness</h3>
                    <p>Health & Nutrition</p>
                </a>
            </div>
        </div>
    </section>
    
    <section class="offer-banner">
        <div class="container">
            <div class="offer-content">
                <h2>🎉 Grand Beauty Sale!</h2>
                <p>Get up to 50% OFF on premium beauty products</p>
                <a href="products.php" class="btn btn-secondary">Explore Deals</a>
            </div>
        </div>
    </section>
    
    <section class="products-section">
        <div class="container">
            <h2 class="section-title">Bestsellers</h2>
            <div class="products-grid">
                <?php foreach (array_slice($bestsellers, 0, 4) as $product): ?>
                    <div class="product-card">
                        <?php if ($product['discount'] > 0): ?>
                            <span class="discount-badge">-<?php echo $product['discount']; ?>%</span>
                        <?php endif; ?>
                        
                        <button class="wishlist-btn <?php echo isInWishlist($product['id']) ? 'active' : ''; ?>" 
                                onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                            <i class="<?php echo isInWishlist($product['id']) ? 'fas' : 'far'; ?> fa-heart"></i>
                        </button>
                        
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </a>
                        
                        <div class="product-info">
                            <p class="brand"><?php echo htmlspecialchars($product['brand']); ?></p>
                            <h3><a href="product-detail.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                            
                            <div class="rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= floor($product['rating']) ? 'filled' : ''; ?>"></i>
                                <?php endfor; ?>
                                <span>(<?php echo $product['reviews']; ?>)</span>
                            </div>
                            
                            <div class="price">
                                <span class="current-price">₹<?php echo number_format($product['price']); ?></span>
                                <?php if ($product['discount'] > 0): ?>
                                    <span class="original-price">₹<?php echo number_format($product['original_price']); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <button class="btn btn-add-cart" onclick="addToCartQuick(<?php echo $product['id']; ?>)">
                                Add to Bag
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="view-all-btn">
                <a href="products.php" class="btn btn-outline">View All Products</a>
            </div>
        </div>
    </section>
    
    <section class="brands-section">
        <div class="container">
            <h2 class="section-title">Featured Brands</h2>
            <div class="brands-grid">
                <div class="brand-item">
                    <h3>Nykaa Cosmetics</h3>
                </div>
                <div class="brand-item">
                    <h3>Maybelline</h3>
                </div>
                <div class="brand-item">
                    <h3>L'Oreal</h3>
                </div>
                <div class="brand-item">
                    <h3>M.A.C</h3>
                </div>
                <div class="brand-item">
                    <h3>Lakme</h3>
                </div>
                <div class="brand-item">
                    <h3>Nykaa Naturals</h3>
                </div>
            </div>
        </div>
    </section>
    
    <section class="features-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-shipping-fast"></i>
                    <h3>Free Shipping</h3>
                    <p>On orders above ₹499</p>
                </div>
                
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>100% Authentic</h3>
                    <p>Guaranteed genuine products</p>
                </div>
                
                <div class="feature-item">
                    <i class="fas fa-undo"></i>
                    <h3>Easy Returns</h3>
                    <p>15-day return policy</p>
                </div>
                
                <div class="feature-item">
                    <i class="fas fa-headset"></i>
                    <h3>24/7 Support</h3>
                    <p>Customer care always available</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
