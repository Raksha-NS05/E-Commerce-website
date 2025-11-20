<?php
require_once 'includes/session.php';
$pageTitle = 'Wishlist';
$wishlistItems = getWishlistItems();
?>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Wishlist</span>
        </div>
    </div>
    
    <div class="wishlist-page">
        <div class="container">
            <h1>My Wishlist (<?php echo count($wishlistItems); ?> <?php echo count($wishlistItems) === 1 ? 'item' : 'items'; ?>)</h1>
            
            <?php if (count($wishlistItems) > 0): ?>
                <div class="products-grid">
                    <?php foreach ($wishlistItems as $product): ?>
                        <div class="product-card">
                            <?php if ($product['discount'] > 0): ?>
                                <span class="discount-badge">-<?php echo $product['discount']; ?>%</span>
                            <?php endif; ?>
                            
                            <button class="wishlist-btn active" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                                <i class="fas fa-heart"></i>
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
            <?php else: ?>
                <div class="empty-wishlist">
                    <i class="far fa-heart"></i>
                    <h2>Your wishlist is empty</h2>
                    <p>Save your favorite items here</p>
                    <a href="products.php" class="btn btn-primary">Explore Products</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
