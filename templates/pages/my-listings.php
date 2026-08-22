<?php
declare(strict_types=1);
use SellitZA\Support\Categories;
use SellitZA\Support\Html;
/** @var array<int, array<string, mixed>> $products */
?>
<h1 class="page-heading">My Listings</h1>

<?php if ($products === []): ?>
    <p class="empty-state">You have not listed anything yet.
       <a href="add-product.php">List your first product</a>.</p>
<?php else: ?>
<div class="table-scroll">
    <table class="data-table">
        <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><img class="thumb" src="uploads/products/<?= Html::e($product['image']) ?>" alt=""></td>
                <td><?= Html::e($product['title']) ?></td>
                <td><?= Html::e(Categories::name((int) $product['categoryID'])) ?></td>
                <td><?= Html::money($product['price']) ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Delete this listing?');">
                        <button class="btn btn-danger" name="delete"
                                value="<?= (int) $product['id'] ?>">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
