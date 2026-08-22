<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

SellitZA\Auth::logout();

header('Location: index.php');
exit;
