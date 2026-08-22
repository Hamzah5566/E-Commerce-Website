<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

http_response_code(404);

SellitZA\Support\View::render('not-found', ['title' => 'Page not found']);
