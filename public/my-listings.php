<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\ProductRepository;
use SellitZA\Support\View;

$userId   = Auth::requireLogin();
$products = new ProductRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    // Scoped to the owner so a seller cannot delete another seller listing.
    $products->delete((int) $_POST['delete'], $userId);
    header('Location: my-listings.php');
    exit;
}

View::render('my-listings', [
    'title'    => 'My Listings',
    'products' => $products->bySeller($userId),
]);
