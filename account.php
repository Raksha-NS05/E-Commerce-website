<?php
require_once 'includes/session.php';
require_once 'includes/auth.php';

requireLogin();

$pageTitle = 'My Account';
$user = getCurrentUser();
?>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    <div class="account-page">
        <div class="container">
            <div class="account-header">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p>Manage your account and orders</p>
            </div>
            
            <div class="account-layout">
                <aside class="account-sidebar">
                    <div class="account-menu">
                        <a href="#profile" class="menu-item active">
                            <i class="fas fa-user"></i>
                            <span>Profile Information</span>
                        </a>
                        <a href="cart.php" class="menu-item">
                            <i class="fas fa-shopping-bag"></i>
                            <span>My Orders</span>
                        </a>
                        <a href="wishlist.php" class="menu-item">
                            <i class="fas fa-heart"></i>
                            <span>My Wishlist</span>
                        </a>
                        <a href="#addresses" class="menu-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Saved Addresses</span>
                        </a>
                        <a href="#settings" class="menu-item">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                        <a href="logout.php" class="menu-item logout">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </aside>
                
                <div class="account-content">
                    <div class="content-section" id="profile">
                        <h2>Profile Information</h2>
                        
                        <div class="profile-card">
                            <div class="profile-header">
                                <div class="profile-avatar">
                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                </div>
                                <div class="profile-info">
                                    <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                                </div>
                            </div>
                            
                            <div class="profile-details">
                                <div class="detail-row">
                                    <span class="label">Full Name:</span>
                                    <span class="value"><?php echo htmlspecialchars($user['name']); ?></span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Email:</span>
                                    <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Member Since:</span>
                                    <span class="value">November 2025</span>
                                </div>
                            </div>
                            
                            <button class="btn btn-outline">Edit Profile</button>
                        </div>
                    </div>
                    
                    <div class="account-stats">
                        <div class="stat-card">
                            <i class="fas fa-shopping-cart"></i>
                            <div class="stat-info">
                                <h4><?php echo getCartCount(); ?></h4>
                                <p>Items in Cart</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <i class="fas fa-heart"></i>
                            <div class="stat-info">
                                <h4><?php echo count($_SESSION['wishlist']); ?></h4>
                                <p>Wishlist Items</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <i class="fas fa-box"></i>
                            <div class="stat-info">
                                <h4>0</h4>
                                <p>Total Orders</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="quick-actions">
                        <h2>Quick Actions</h2>
                        <div class="actions-grid">
                            <a href="products.php" class="action-card">
                                <i class="fas fa-shopping-bag"></i>
                                <h3>Shop Now</h3>
                                <p>Explore our products</p>
                            </a>
                            
                            <a href="cart.php" class="action-card">
                                <i class="fas fa-credit-card"></i>
                                <h3>View Cart</h3>
                                <p>Complete your purchase</p>
                            </a>
                            
                            <a href="wishlist.php" class="action-card">
                                <i class="fas fa-heart"></i>
                                <h3>My Wishlist</h3>
                                <p>View saved items</p>
                            </a>
                            
                            <a href="#" class="action-card">
                                <i class="fas fa-gift"></i>
                                <h3>Offers</h3>
                                <p>View exclusive deals</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
