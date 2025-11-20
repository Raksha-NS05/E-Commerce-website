<?php
require_once 'includes/session.php';
$pageTitle = 'Products';

$products = getProducts();
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$minPrice = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 10000;
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'featured';

$filteredProducts = array_filter($products, function($product) use ($category, $search, $minPrice, $maxPrice) {
    $matchesCategory = ($category === 'all' || $product['category'] === $category);
    $matchesSearch = (empty($search) || 
        stripos($product['name'], $search) !== false || 
        stripos($product['brand'], $search) !== false ||
        stripos($product['category'], $search) !== false);
    $matchesPrice = ($product['price'] >= $minPrice && $product['price'] <= $maxPrice);
    
    return $matchesCategory && $matchesSearch && $matchesPrice;
});

if ($sortBy === 'price_low') {
    usort($filteredProducts, function($a, $b) { return $a['price'] - $b['price']; });
} elseif ($sortBy === 'price_high') {
    usort($filteredProducts, function($a, $b) { return $b['price'] - $a['price']; });
} elseif ($sortBy === 'rating') {
    usort($filteredProducts, function($a, $b) { return $b['rating'] - $a['rating']; });
} elseif ($sortBy === 'discount') {
    usort($filteredProducts, function($a, $b) { return $b['discount'] - $a['discount']; });
}

$categories = array_unique(array_column($products, 'category'));
$brands = array_unique(array_column($products, 'brand'));
?>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span><?php echo $category !== 'all' ? htmlspecialchars($category) : 'All Products'; ?></span>
        </div>
    </div>
    
    <div class="products-page">
        <div class="container">
            <div class="products-layout">
                <aside class="filters-sidebar">
                    <div class="filter-section">
                        <h3>Categories</h3>
                        <ul class="filter-list">
                            <li>
                                <a href="products.php" class="<?php echo $category === 'all' ? 'active' : ''; ?>">
                                    All Products
                                </a>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a href="products.php?category=<?php echo urlencode($cat); ?>" 
                                       class="<?php echo $category === $cat ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($cat); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="filter-section">
                        <h3>Price Range</h3>
                        <div class="price-filter">
                            <input type="number" id="minPrice" value="<?php echo $minPrice; ?>" min="0" placeholder="Min">
                            <span>to</span>
                            <input type="number" id="maxPrice" value="<?php echo $maxPrice; ?>" min="0" placeholder="Max">
                            <button class="btn btn-small" onclick="applyPriceFilter()">Apply</button>
                        </div>
                    </div>
                    
                    <div class="filter-section">
                        <h3>Brands</h3>
                        <ul class="filter-list">
                            <?php foreach ($brands as $brand): ?>
                                <li>
                                    <label>
                                        <input type="checkbox" class="brand-filter" value="<?php echo htmlspecialchars($brand); ?>">
                                        <?php echo htmlspecialchars($brand); ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>
                
                <div class="products-content">
                    <div class="products-header">
                        <h1><?php echo $category !== 'all' ? htmlspecialchars($category) : 'All Products'; ?></h1>
                        <p><?php echo count($filteredProducts); ?> Products Found</p>
                    </div>
                    
                    <div class="products-toolbar">
                        <div class="filter-toggle" onclick="toggleFilters()">
                            <i class="fas fa-filter"></i> Filters
                        </div>
                        
                        <div class="sort-options">
                            <label>Sort by:</label>
                            <select id="sortSelect" onchange="applySorting(this.value)">
                                <option value="featured" <?php echo $sortBy === 'featured' ? 'selected' : ''; ?>>Featured</option>
                                <option value="price_low" <?php echo $sortBy === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sortBy === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="rating" <?php echo $sortBy === 'rating' ? 'selected' : ''; ?>>Top Rated</option>
                                <option value="discount" <?php echo $sortBy === 'discount' ? 'selected' : ''; ?>>Discount</option>
                            </select>
                        </div>
                    </div>
                    
                    <?php if (count($filteredProducts) > 0): ?>
                        <div class="products-grid">
                            <?php foreach ($filteredProducts as $product): ?>
                                <div class="product-card" data-brand="<?php echo htmlspecialchars($product['brand']); ?>">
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
                    <?php else: ?>
                        <div class="no-products">
                            <i class="fas fa-search"></i>
                            <h3>No products found</h3>
                            <p>Try adjusting your filters or search terms</p>
                            <a href="products.php" class="btn btn-primary">View All Products</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
