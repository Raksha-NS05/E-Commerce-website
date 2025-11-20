<?php
require_once 'includes/session.php';

$cart = $_SESSION['cart'] ?? [];
$wishlist = $_SESSION['wishlist'] ?? [];

unset($_SESSION['user']);

session_regenerate_id(true);

$_SESSION['cart'] = $cart;
$_SESSION['wishlist'] = $wishlist;

header('Location: index.php');
exit;
?>
