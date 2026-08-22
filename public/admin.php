<?php

declare(strict_types=1);

/**
 * Administrator dashboard: users, products and orders.
 */

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\OrderRepository;
use SellitZA\Repository\ProductRepository;
use SellitZA\Repository\UserRepository;
use SellitZA\Support\View;

Auth::requireAdmin();

$users    = new UserRepository();
$products = new ProductRepository();
$orders   = new OrderRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_user'])) {
        $users->delete((int) $_POST['delete_user']);
    } elseif (isset($_POST['delete_product'])) {
        $products->delete((int) $_POST['delete_product']);
    }

    header('Location: admin.php');
    exit;
}

View::render('admin', [
    'title'        => 'Admin Dashboard',
    'users'        => $users->all(),
    'products'     => $products->all(),
    'ordersToday'  => $orders->placedToday(),
    'allOrders'    => $orders->all(),
]);
