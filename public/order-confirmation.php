<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\OrderRepository;
use SellitZA\Support\View;

$userId     = Auth::requireLogin();
$checkoutId = (string) ($_GET['ref'] ?? '');
$lines      = (new OrderRepository())->byCheckoutId($checkoutId);

// Only the buyer may view their own confirmation.
$lines = array_values(array_filter(
    $lines,
    static fn (array $line): bool => (int) $line['BuyerID'] === $userId
));

if ($lines === []) {
    http_response_code(404);
    View::render('not-found', ['title' => 'Order not found']);
    exit;
}

View::render('order-confirmation', [
    'title'      => 'Order Confirmation',
    'lines'      => $lines,
    'checkoutId' => $checkoutId,
    'total'      => array_sum(array_column($lines, 'TotalAmount')),
]);
