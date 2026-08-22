<?php
declare(strict_types=1);
use SellitZA\Support\Html;
/** @var array<int, array<string, mixed>> $lines */
/** @var string $checkoutId */
/** @var float $total */
$first = $lines[0];
?>
<section class="confirmation">
    <h1 class="page-heading">Order Placed Successfully</h1>

    <dl class="summary-list">
        <dt>Order reference</dt><dd><?= Html::e($checkoutId) ?></dd>
        <dt>Total amount</dt><dd><?= Html::money($total) ?></dd>
    </dl>

    <h2>Shipping to</h2>
    <address>
        <?= Html::e($first['FirstName'] . ' ' . $first['LastName']) ?><br>
        <?= Html::e($first['Street']) ?>, <?= Html::e($first['Suburb']) ?><br>
        <?= Html::e($first['City']) ?>, <?= Html::e($first['PostalCode']) ?><br>
        <?= Html::e($first['Country']) ?>
    </address>

    <h2>Items ordered</h2>
    <ul class="summary-items">
        <?php foreach ($lines as $line): ?>
            <li><span><?= Html::e($line['ProductName']) ?></span>
                <span>Quantity: <?= (int) $line['Quantity'] ?></span>
                <span><?= Html::money($line['TotalAmount']) ?></span></li>
        <?php endforeach; ?>
    </ul>

    <a class="btn btn-primary" href="my-orders.php">View My Orders</a>
</section>
