<?php

declare(strict_types=1);

use SellitZA\Support\Categories;
use SellitZA\Support\Html;

/** @var array<int, array<string, mixed>> $latest */
/** @var string $search */
?>

<section class="hero">
    <h1>Buy and sell quality second-hand goods across South Africa.</h1>
    <form class="search-form" method="get" action="index.php">
        <label class="sr-only" for="q">Search listings</label>
        <input type="search" id="q" name="q" value="<?= Html::e($search) ?>" placeholder="Search for anything">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</section>

<?php if ($search === ''): ?>
<section class="categories">
    <h2 class="section-heading">Shop by category</h2>
    <div class="category-grid">
        <?php foreach (Categories::all() as $category): ?>
            <a class="category-tile category-<?= Html::e($category['slug']) ?>"
               href="category.php?c=<?= Html::e($category['slug']) ?>">
                <span><?= Html::e($category['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="products">
    <h2 class="section-heading">
        <?= $search === '' ? 'Latest listings' : 'Results for "' . Html::e($search) . '"' ?>
    </h2>

    <?php if ($latest === []): ?>
        <p class="empty-state">Nothing to show yet.</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($latest as $product): ?>
                <article class="product-card">
                    <img src="uploads/products/<?= Html::e($product['image']) ?>"
                         alt="<?= Html::e($product['title']) ?>" loading="lazy">
                    <h3 class="product-title"><?= Html::e($product['title']) ?></h3>
                    <p class="product-price"><?= Html::money($product['price']) ?></p>
                    <a class="btn btn-ghost"
                       href="category.php?c=<?= (int) $product['categoryID'] ?>">View in category</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
