<?php

declare(strict_types=1);

use SellitZA\Auth;
use SellitZA\Repository\CartRepository;
use SellitZA\Support\Categories;
use SellitZA\Support\Html;

/**
 * Shared page header.
 *
 * Previously this markup, and roughly two hundred lines of CSS with it, was pasted
 * into every page file. It now exists once.
 */

$currentUser = Auth::user();
$cartCount   = Auth::check() ? (new CartRepository())->count((int) Auth::id()) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::e($title ?? 'SellitZA') ?></title>
    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>

<header class="site-header">
    <a class="brand" href="index.php" aria-label="SellitZA home">
        <span class="brand-s">S</span><span class="brand-e">e</span><span class="brand-l">l</span><span
            class="brand-l2">l</span><span class="brand-i">i</span><span class="brand-t">t</span><span
            class="brand-z">Z</span><span class="brand-a">A</span>
    </a>

    <nav class="site-nav">
        <?php foreach (Categories::all() as $id => $category): ?>
            <a href="category.php?c=<?= Html::e($category['slug']) ?>"><?= Html::e($category['name']) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="header-actions">
        <?php if ($currentUser !== null): ?>
            <a class="btn btn-primary" href="add-product.php">Sell Now</a>
            <a class="btn btn-ghost" href="cart.php">Cart <span class="cart-count"><?= $cartCount ?></span></a>
            <div class="account-menu">
                <button type="button" class="account-toggle" aria-haspopup="true" aria-expanded="false">
                    <?= Html::e($currentUser['Name'] ?? 'Account') ?>
                </button>
                <div class="account-dropdown">
                    <a href="my-orders.php">My Orders</a>
                    <a href="my-listings.php">My Listings</a>
                    <a href="messages.php">Messages</a>
                    <a href="profile.php">Edit Profile</a>
                    <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                        <a href="admin.php">Admin Dashboard</a>
                    <?php endif; ?>
                    <a href="logout.php">Log Out</a>
                </div>
            </div>
        <?php else: ?>
            <a class="btn btn-ghost" href="register.php">Sign Up</a>
            <a class="btn btn-primary" href="login.php">Log In</a>
            <a class="btn btn-ghost" href="cart.php">Cart <span class="cart-count">0</span></a>
        <?php endif; ?>
    </div>
</header>

<main class="site-main">
<?php if (!empty($messages)): ?>
    <div class="flash-list">
        <?php foreach ((array) $messages as $flash): ?>
            <p class="flash"><?= Html::e($flash) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
