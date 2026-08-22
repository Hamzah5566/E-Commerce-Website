<?php

declare(strict_types=1);

use SellitZA\Support\Html;

/** @var array<int, array<string, mixed>> $items */
/** @var float $total */
?>

<h1 class="page-heading">Your Shopping Cart</h1>

<?php if ($items === []): ?>
    <p class="empty-state">Your cart is empty. <a href="index.php">Browse listings</a>.</p>
<?php else: ?>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr><th>Image</th><th>Product</th><th>Price</th><th>Quantity</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><img class="thumb" src="uploads/products/<?= Html::e($item['Image']) ?>" alt=""></td>
                        <td><?= Html::e($item['Name']) ?></td>
                        <td><?= Html::money($item['Price']) ?></td>
                        <td>1</td>
                        <td>
                            <form method="post">
                                <button class="btn btn-danger" name="remove"
                                        value="<?= (int) $item['id'] ?>">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="cart-summary">
        <p class="cart-total">Total: <strong><?= Html::money($total) ?></strong></p>
        <a class="btn btn-ghost" href="index.php">Continue Shopping</a>
        <a class="btn btn-primary" href="checkout.php">Proceed to Checkout</a>
    </div>
<?php endif; ?>
