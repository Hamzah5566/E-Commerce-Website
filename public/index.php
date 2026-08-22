<?php

declare(strict_types=1);

/**
 * Home page: the category grid and the newest listings.
 */

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Repository\ProductRepository;
use SellitZA\Support\View;

$search  = trim((string) ($_GET['q'] ?? ''));
$repo    = new ProductRepository();
$latest  = $search !== '' ? $repo->search($search) : array_slice($repo->all(), 0, 8);

View::render('home', [
    'title'   => $search !== '' ? 'Search results' : 'SellitZA - Buy and sell in South Africa',
    'latest'  => $latest,
    'search'  => $search,
]);
