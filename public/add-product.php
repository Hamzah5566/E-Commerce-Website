<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\ProductRepository;
use SellitZA\Support\Categories;
use SellitZA\Support\Upload;
use SellitZA\Support\View;

$userId   = Auth::requireLogin();
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $price       = (float) ($_POST['price'] ?? 0);
    $discounted  = $_POST['discounted_price'] !== '' ? (float) $_POST['discounted_price'] : null;
    $categoryId  = (int) ($_POST['categoryID'] ?? 0);

    if ($title === '' || $description === '') {
        $messages[] = 'Please give the listing a name and a description.';
    } elseif ($price <= 0) {
        $messages[] = 'Please enter a price greater than zero.';
    } elseif (Categories::find($categoryId) === null) {
        $messages[] = 'Please choose a category.';
    } elseif ($discounted !== null && $discounted >= $price) {
        $messages[] = 'The discounted price must be lower than the original price.';
    } else {
        try {
            $image = Upload::storeImage($_FILES['image'] ?? [], 'products');

            (new ProductRepository())->create([
                'userID'           => $userId,
                'title'            => $title,
                'description'      => $description,
                'price'            => $price,
                'discounted_price' => $discounted,
                'image'            => $image,
                'categoryID'       => $categoryId,
            ]);

            header('Location: my-listings.php');
            exit;
        } catch (RuntimeException $e) {
            $messages[] = $e->getMessage();
        }
    }
}

View::render('add-product', [
    'title'    => 'List a Product',
    'messages' => $messages,
]);
