<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

SellitZA\Support\View::render('faq', ['title' => 'Frequently Asked Questions']);
