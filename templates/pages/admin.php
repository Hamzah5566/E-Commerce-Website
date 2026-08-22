<?php
declare(strict_types=1);
use SellitZA\Support\Categories;
use SellitZA\Support\Html;
/** @var array<int, array<string, mixed>> $users */
/** @var array<int, array<string, mixed>> $products */
/** @var array<int, array<string, mixed>> $ordersToday */
/** @var array<int, array<string, mixed>> $allOrders */
?>
<h1 class="page-heading">Admin Dashboard</h1>

<div class="stat-row">
    <div class="stat"><span class="stat-value"><?= count($users) ?></span><span class="stat-label">Users</span></div>
    <div class="stat"><span class="stat-value"><?= count($products) ?></span><span class="stat-label">Listings</span></div>
    <div class="stat"><span class="stat-value"><?= count($ordersToday) ?></span><span class="stat-label">Orders today</span></div>
    <div class="stat"><span class="stat-value"><?= count($allOrders) ?></span><span class="stat-label">Orders total</span></div>
</div>

<section>
    <h2 class="section-heading">Users (<?= count($users) ?>)</h2>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= (int) $user['id'] ?></td>
                    <td><?= Html::e($user['Name'] . ' ' . $user['Surname']) ?></td>
                    <td><?= Html::e($user['Email']) ?></td>
                    <td><?= Html::e($user['role'] ?? 'user') ?></td>
                    <td><?= Html::e((string) ($user['Created'] ?? '')) ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this user?');">
                            <button class="btn btn-danger" name="delete_user"
                                    value="<?= (int) $user['id'] ?>">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section>
    <h2 class="section-heading">Products (<?= count($products) ?>)</h2>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Price</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= (int) $product['id'] ?></td>
                    <td><?= Html::e($product['title']) ?></td>
                    <td><?= Html::e(Categories::name((int) $product['categoryID'])) ?></td>
                    <td><?= Html::money($product['price']) ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this listing?');">
                            <button class="btn btn-danger" name="delete_product"
                                    value="<?= (int) $product['id'] ?>">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section>
    <h2 class="section-heading">Orders today (<?= count($ordersToday) ?>)</h2>
    <?php if ($ordersToday === []): ?>
        <p class="empty-state">No orders placed today.</p>
    <?php else: ?>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>Reference</th><th>Product</th><th>Buyer</th><th>Total</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($ordersToday as $order): ?>
                <tr>
                    <td><?= Html::e($order['CheckoutID']) ?></td>
                    <td><?= Html::e($order['ProductName']) ?></td>
                    <td><?= Html::e($order['FirstName'] . ' ' . $order['LastName']) ?></td>
                    <td><?= Html::money($order['TotalAmount']) ?></td>
                    <td><?= Html::e((string) $order['OrderDate']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
