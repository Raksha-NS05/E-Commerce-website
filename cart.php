<?php
require_once 'includes/session.php';

if (isset($_POST['action'])) {
    if ($_POST['action'] === 'update') {
        $productId = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        updateCartQuantity($productId, $quantity);
    } elseif ($_POST['action'] === 'remove') {
        $productId = (int)$_POST['product_id'];
        removeFromCart($productId);
    }
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'cart_count' => getCartCount(),
        'cart_total' => getCartTotal()
    ]);
    exit;
}

$pageTitle = 'Shopping Bag';
$cartItems = getCartItems();
$cartTotal = getCartTotal();
$cartCount = getCartCount();
?>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Shopping Bag</span>
        </div>
    </div>
    
    <div class="cart-page">
        <div class="container">
            <h1>Shopping Bag (<?php echo $cartCount; ?> <?php echo $cartCount === 1 ? 'item' : 'items'; ?>)</h1>
            
            <?php if (count($cartItems) > 0): ?>
                <div class="cart-layout">
                    <div class="cart-items">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="cart-item" data-product-id="<?php echo $item['id']; ?>">
                                <div class="item-image">
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                
                                <div class="item-details">
                                    <h3><a href="product-detail.php?id=<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h3>
                                    <p class="brand"><?php echo htmlspecialchars($item['brand']); ?></p>
                                    <p class="item-price">₹<?php echo number_format($item['price']); ?></p>
                                    
                                    <div class="item-quantity">
                                        <label>Quantity:</label>
                                        <div class="quantity-controls">
                                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">-</button>
                                            <span class="quantity-value"><?php echo $item['quantity']; ?></span>
                                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="item-actions">
                                    <p class="item-total">₹<?php echo number_format($item['price'] * $item['quantity']); ?></p>
                                    <button class="remove-btn" onclick="removeFromCartItem(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <h3>Order Summary</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal (<?php echo $cartCount; ?> <?php echo $cartCount === 1 ? 'item' : 'items'; ?>)</span>
                            <span id="subtotal">₹<?php echo number_format($cartTotal); ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Delivery Charges</span>
                            <span class="free-delivery">
                                <?php if ($cartTotal >= 499): ?>
                                    <s>₹49</s> FREE
                                <?php else: ?>
                                    ₹49
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <div class="summary-divider"></div>
                        
                        <div class="summary-row total">
                            <span>Total Amount</span>
                            <span id="totalAmount">₹<?php echo number_format($cartTotal >= 499 ? $cartTotal : $cartTotal + 49); ?></span>
                        </div>
                        
                        <?php if ($cartTotal < 499): ?>
                            <p class="free-delivery-info">
                                <i class="fas fa-info-circle"></i>
                                Add ₹<?php echo 499 - $cartTotal; ?> more to get FREE delivery
                            </p>
                        <?php else: ?>
                            <p class="free-delivery-info success">
                                <i class="fas fa-check-circle"></i>
                                Yay! You get FREE delivery
                            </p>
                        <?php endif; ?>
                        
                        <button class="btn btn-primary btn-block">Proceed to Checkout</button>
                        
                        <div class="secure-checkout">
                            <i class="fas fa-lock"></i>
                            <span>Secure Checkout</span>
                        </div>
                    </div>
                </div>
                
                <div class="continue-shopping">
                    <a href="products.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            <?php else: ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-bag"></i>
                    <h2>Your bag is empty</h2>
                    <p>Looks like you haven't added anything to your bag yet</p>
                    <a href="products.php" class="btn btn-primary">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
