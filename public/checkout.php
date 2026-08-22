<?php

declare(strict_types=1);

/**
 * Collects delivery details and converts the cart into order rows.
 */

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Database;
use SellitZA\Repository\CartRepository;
use SellitZA\Repository\OrderRepository;
use SellitZA\Repository\ProductRepository;
use SellitZA\Support\View;

$userId = Auth::requireLogin();
$cart   = new CartRepository();
$items  = $cart->forUser($userId);

if ($items === []) {
    header('Location: cart.php');
    exit;
}

$messages = [];
$required = ['name', 'surname', 'email', 'phone', 'street', 'suburb', 'city', 'postal', 'country'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $missing = array_filter($required, static fn (string $f): bool => trim((string) ($_POST[$f] ?? '')) === '');

    if ($missing !== []) {
        $messages[] = 'Please complete every required field.';
    } else {
        $checkoutId = 'chk_' . bin2hex(random_bytes(8));
        $products   = new ProductRepository();
        $orders     = new OrderRepository();
        $db         = Database::connection();

        // One checkout can span several sellers, so the rows are written together
        // and rolled back as a unit if any of them fails.
        $db->beginTransaction();

        try {
            foreach ($items as $line) {
                $product  = $products->find((int) $line['ProductID']);
                $quantity = 1;

                $orders->create([
                    'ProductID'     => (int) $line['ProductID'],
                    'ProductName'   => $line['Name'],
                    'SellerID'      => (int) ($product['userID'] ?? 0),
                    'BuyerID'       => $userId,
                    'Quantity'      => $quantity,
                    'TotalAmount'   => (float) $line['Price'] * $quantity,
                    'PaymentMethod' => $_POST['payment'] ?? 'cash on delivery',
                    'FirstName'     => $_POST['name'],
                    'LastName'      => $_POST['surname'],
                    'Email'         => $_POST['email'],
                    'ContactNumber' => $_POST['phone'],
                    'FullAddress'   => implode(', ', array_filter([
                        $_POST['street'], $_POST['apartment'] ?? '', $_POST['suburb'],
                        $_POST['city'], $_POST['province'] ?? '', $_POST['postal'], $_POST['country'],
                    ])),
                    'Street'        => $_POST['street'],
                    'Suburb'        => $_POST['suburb'],
                    'City'          => $_POST['city'],
                    'Province'      => $_POST['province'] ?? '',
                    'Country'       => $_POST['country'],
                    'PostalCode'    => $_POST['postal'],
                    'Apartment'     => $_POST['apartment'] ?? '',
                    'CheckoutID'    => $checkoutId,
                ]);
            }

            $cart->clear($userId);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            error_log('Checkout failed: ' . $e->getMessage());
            $messages[] = 'We could not place your order. Please try again.';
        }

        if ($messages === []) {
            header('Location: order-confirmation.php?ref=' . urlencode($checkoutId));
            exit;
        }
    }
}

View::render('checkout', [
    'title'    => 'Checkout',
    'items'    => $items,
    'total'    => $cart->total($userId),
    'messages' => $messages,
    'user'     => Auth::user(),
]);
