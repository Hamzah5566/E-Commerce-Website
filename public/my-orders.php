<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\OrderRepository;
use SellitZA\Support\View;

$userId = Auth::requireLogin();
$orders = new OrderRepository();

View::render('my-orders', [
    'title'    => 'My Orders',
    'bought'   => $orders->forBuyer($userId),
    'sold'     => $orders->forSeller($userId),
]);
