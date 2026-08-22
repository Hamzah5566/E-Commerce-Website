<?php

declare(strict_types=1);

/**
 * The signed-in shopper's cart.
 */

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\CartRepository;
use SellitZA\Support\View;

$userId = Auth::requireLogin();
$cart   = new CartRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $cart->remove($userId, (int) $_POST['remove']);
    header('Location: cart.php');
    exit;
}

View::render('cart', [
    'title' => 'Your Shopping Cart',
    'items' => $cart->forUser($userId),
    'total' => $cart->total($userId),
]);
