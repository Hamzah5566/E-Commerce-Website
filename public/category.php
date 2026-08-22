<?php

declare(strict_types=1);

/**
 * Product listings for one category.
 *
 * This replaces Automotive.php, Clothing.php, Dailyessentials.php, Electronics.php,
 * Jewelry.php, Toys.php and h&b.php, which between them were 2,618 lines that
 * differed only by the category id in a single query.
 */

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\CartRepository;
use SellitZA\Repository\ProductRepository;
use SellitZA\Support\Categories;
use SellitZA\Support\View;

$messages = [];

// Accept either a slug (?c=electronics) or a numeric id (?c=1).
$requested  = trim((string) ($_GET['c'] ?? ''));
$categoryId = ctype_digit($requested)
    ? (int) $requested
    : Categories::idForSlug($requested);

if ($categoryId === null || Categories::find($categoryId) === null) {
    http_response_code(404);
    View::render('not-found', ['title' => 'Category not found']);
    exit;
}

$products = (new ProductRepository())->byCategory($categoryId);

// Adding to the cart posts back to this page.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!Auth::check()) {
        $messages[] = 'Please log in to add products to your cart.';
    } else {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $product   = (new ProductRepository())->find($productId);

        if ($product === null) {
            $messages[] = 'That product is no longer available.';
        } elseif ((new CartRepository())->add((int) Auth::id(), $product)) {
            header('Location: cart.php');
            exit;
        } else {
            $messages[] = 'That product is already in your cart.';
        }
    }
}

View::render('category', [
    'title'      => Categories::name($categoryId),
    'categoryId' => $categoryId,
    'products'   => $products,
    'messages'   => $messages,
]);
