<?php
require_once 'includes/session.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Login';
$error = '';
$redirectUrl = $_GET['redirect'] ?? 'account.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email format';
    } else {
        if (login($email, $password)) {
            header('Location: ' . $redirectUrl);
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<main class="main-content">
    <div class="auth-page">
        <div class="container">
            <div class="auth-container">
                <div class="auth-box">
                    <h1>Welcome Back!</h1>
                    <p class="auth-subtitle">Login to your Nykaa account</p>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>" class="auth-form">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required autofocus>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember_me">
                                <span>Remember me</span>
                            </label>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block btn-large">Login</button>
                    </form>
                    
                    <div class="auth-divider">
                        <span>OR</span>
                    </div>
                    
                    <div class="social-login">
                        <button class="btn-social btn-google">
                            <i class="fab fa-google"></i>
                            Continue with Google
                        </button>
                        <button class="btn-social btn-facebook">
                            <i class="fab fa-facebook-f"></i>
                            Continue with Facebook
                        </button>
                    </div>
                    
                    <div class="auth-footer">
                        Don't have an account? <a href="register.php">Register now</a>
                    </div>
                    
                    <div class="auth-features">
                        <div class="feature">
                            <i class="fas fa-lock"></i>
                            <span>100% Secure</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-heart"></i>
                            <span>Save Favorites</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-history"></i>
                            <span>Order History</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
