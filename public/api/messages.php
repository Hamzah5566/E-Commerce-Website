<?php

declare(strict_types=1);

/**
 * JSON endpoint backing the Message Seller dialog.
 *
 * GET  returns the conversation between the signed-in user and one other party
 *      about a single product. POST appends a message to it.
 */

require dirname(__DIR__, 2) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\MessageRepository;

header('Content-Type: application/json');

$userId = Auth::id();

if ($userId === null) {
    http_response_code(401);
    echo json_encode(['error' => 'You must be logged in.']);
    exit;
}

$repository = new MessageRepository();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload    = json_decode(file_get_contents('php://input') ?: '[]', true) ?: [];
    $productId  = (int) ($payload['product_id'] ?? 0);
    $receiverId = (int) ($payload['receiver_id'] ?? 0);
    $body       = trim((string) ($payload['message'] ?? ''));

    if ($productId <= 0 || $receiverId <= 0 || $body === '') {
        http_response_code(422);
        echo json_encode(['error' => 'A product, a recipient and a message are required.']);
        exit;
    }

    $repository->send($productId, $userId, $receiverId, $body);
    echo json_encode(['status' => 'sent']);
    exit;
}

$productId = (int) ($_GET['product_id'] ?? 0);
$otherId   = (int) ($_GET['receiver_id'] ?? 0);

echo json_encode([
    'messages' => $repository->conversation($productId, $userId, $otherId),
    'me'       => $userId,
]);
