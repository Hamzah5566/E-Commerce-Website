<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\MessageRepository;
use SellitZA\Support\View;

$userId = Auth::requireLogin();

View::render('messages', [
    'title'    => 'Messages',
    'messages' => [],
    'threads'  => (new MessageRepository())->forSeller($userId),
]);
