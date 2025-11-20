<?php
require_once 'includes/session.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$product = getProductById($productId);

if (!$product) {
    header('Location: products.php');
    exit;
}

$pageTitle = $product['name'];

$allProducts = getProducts();
$relatedProducts = array_filter($allProducts, function($p) use ($product) {
    return $p['category'] === $product['category'] && $p['id'] !== $product['id'];
});
$relatedProducts = array_slice($relatedProducts, 0, 4);
?>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <a href="products.php?category=<?php echo urlencode($product['category']); ?>">
                <?php echo htmlspecialchars($product['category']); ?>
            </a>
            <i class="fas fa-chevron-right"></i>
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>
    </div>
    
    <div class="product-detail">
        <div class="container">
            <div class="product-detail-layout">
                <div class="product-images">
                    <div class="main-image">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" id="mainProductImage">
                    </div>
                </div>
                
                <div class="product-details">
                    <p class="brand-name"><?php echo htmlspecialchars($product['brand']); ?></p>
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <div class="rating-detail">
                        <div class="stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= floor($product['rating']) ? 'filled' : ''; ?>"></i>
                            <?php endfor; ?>
                            <span class="rating-number"><?php echo $product['rating']; ?>/5</span>
                        </div>
                        <p class="reviews-count"><?php echo $product['reviews']; ?> Reviews</p>
                    </div>
                    
                    <div class="price-section">
                        <div class="price-main">
                            <span class="current-price">₹<?php echo number_format($product['price']); ?></span>
                            <?php if ($product['discount'] > 0): ?>
                                <span class="original-price">₹<?php echo number_format($product['original_price']); ?></span>
                                <span class="discount-badge"><?php echo $product['discount']; ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                        <p class="tax-info">Inclusive of all taxes</p>
                    </div>
                    
                    <div class="product-description">
                        <h3>Product Description</h3>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                    </div>
                    
                    <div class="product-highlights">
                        <h3>Key Benefits</h3>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Long-lasting formula</li>
                            <li><i class="fas fa-check-circle"></i> Dermatologically tested</li>
                            <li><i class="fas fa-check-circle"></i> Suitable for all skin types</li>
                            <li><i class="fas fa-check-circle"></i> Cruelty-free</li>
                        </ul>
                    </div>
                    
                    <div class="quantity-selector">
                        <label>Quantity:</label>
                        <div class="quantity-controls">
                            <button onclick="decrementQuantity()">-</button>
                            <input type="number" id="quantity" value="1" min="1" max="10" readonly>
                            <button onclick="incrementQuantity()">+</button>
                        </div>
                    </div>
                    
                    <div class="product-actions">
                        <button class="btn btn-primary btn-large" onclick="addToCartFromDetail(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-bag"></i> Add to Bag
                        </button>
                        
                        <button class="btn btn-outline btn-large wishlist-toggle <?php echo isInWishlist($product['id']) ? 'active' : ''; ?>" 
                                onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                            <i class="<?php echo isInWishlist($product['id']) ? 'fas' : 'far'; ?> fa-heart"></i>
                            <?php echo isInWishlist($product['id']) ? 'In Wishlist' : 'Add to Wishlist'; ?>
                        </button>
                    </div>
                    
                    <div class="delivery-info">
                        <div class="info-item">
                            <i class="fas fa-truck"></i>
                            <div>
                                <strong>Free Delivery</strong>
                                <p>On orders above ₹499</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-undo"></i>
                            <div>
                                <strong>Easy Returns</strong>
                                <p>15-day return policy</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <strong>100% Authentic</strong>
                                <p>Products sourced from authorized distributors</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (count($relatedProducts) > 0): ?>
                <section class="related-products">
                    <h2>You May Also Like</h2>
                    <div class="products-grid">
                        <?php foreach ($relatedProducts as $relProduct): ?>
                            <div class="product-card">
                                <?php if ($relProduct['discount'] > 0): ?>
                                    <span class="discount-badge">-<?php echo $relProduct['discount']; ?>%</span>
                                <?php endif; ?>
                                
                                <button class="wishlist-btn <?php echo isInWishlist($relProduct['id']) ? 'active' : ''; ?>" 
                                        onclick="toggleWishlist(<?php echo $relProduct['id']; ?>)">
                                    <i class="<?php echo isInWishlist($relProduct['id']) ? 'fas' : 'far'; ?> fa-heart"></i>
                                </button>
                                
                                <a href="product-detail.php?id=<?php echo $relProduct['id']; ?>">
                                    <img src="<?php echo $relProduct['image']; ?>" alt="<?php echo htmlspecialchars($relProduct['name']); ?>">
                                </a>
                                
                                <div class="product-info">
                                    <p class="brand"><?php echo htmlspecialchars($relProduct['brand']); ?></p>
                                    <h3><a href="product-detail.php?id=<?php echo $relProduct['id']; ?>"><?php echo htmlspecialchars($relProduct['name']); ?></a></h3>
                                    
                                    <div class="rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= floor($relProduct['rating']) ? 'filled' : ''; ?>"></i>
                                        <?php endfor; ?>
                                        <span>(<?php echo $relProduct['reviews']; ?>)</span>
                                    </div>
                                    
                                    <div class="price">
                                        <span class="current-price">₹<?php echo number_format($relProduct['price']); ?></span>
                                        <?php if ($relProduct['discount'] > 0): ?>
                                            <span class="original-price">₹<?php echo number_format($relProduct['original_price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button class="btn btn-add-cart" onclick="addToCartQuick(<?php echo $relProduct['id']; ?>)">
                                        Add to Bag
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
