<?php
declare(strict_types=1);
use SellitZA\Support\Html;
/** @var array<int, array<string, mixed>> $bought */
/** @var array<int, array<string, mixed>> $sold */
?>
<h1 class="page-heading">My Orders</h1>

<h2 class="section-heading">Orders I have placed</h2>
<?php if ($bought === []): ?>
    <p class="empty-state">You have not placed any orders yet.</p>
<?php else: ?>
<div class="table-scroll">
    <table class="data-table">
        <thead><tr><th>Reference</th><th>Product</th><th>Qty</th><th>Total</th><th>Payment</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($bought as $order): ?>
            <tr>
                <td><?= Html::e($order['CheckoutID']) ?></td>
                <td><?= Html::e($order['ProductName']) ?></td>
                <td><?= (int) $order['Quantity'] ?></td>
                <td><?= Html::money($order['TotalAmount']) ?></td>
                <td><?= Html::e($order['PaymentMethod']) ?></td>
                <td><?= Html::e((string) $order['OrderDate']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<h2 class="section-heading">Orders for my listings</h2>
<?php if ($sold === []): ?>
    <p class="empty-state">Nobody has bought from you yet.</p>
<?php else: ?>
<div class="table-scroll">
    <table class="data-table">
        <thead><tr><th>Reference</th><th>Product</th><th>Buyer</th><th>Qty</th><th>Total</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($sold as $order): ?>
            <tr>
                <td><?= Html::e($order['CheckoutID']) ?></td>
                <td><?= Html::e($order['ProductName']) ?></td>
                <td><?= Html::e($order['FirstName'] . ' ' . $order['LastName']) ?></td>
                <td><?= (int) $order['Quantity'] ?></td>
                <td><?= Html::money($order['TotalAmount']) ?></td>
                <td><?= Html::e((string) $order['OrderDate']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
