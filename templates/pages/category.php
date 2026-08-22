<?php

declare(strict_types=1);

use SellitZA\Auth;
use SellitZA\Support\Categories;
use SellitZA\Support\Html;

/**
 * @var int                                $categoryId
 * @var array<int, array<string, mixed>>   $products
 */
?>

<section class="products">
    <h1 class="page-heading"><?= Html::e(Categories::name($categoryId)) ?></h1>

    <?php if ($products === []): ?>
        <p class="empty-state">No products listed in this category yet.</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card">
                    <img
                        src="uploads/products/<?= Html::e($product['image']) ?>"
                        alt="<?= Html::e($product['title']) ?>"
                        loading="lazy">

                    <h2 class="product-title"><?= Html::e($product['title']) ?></h2>

                    <p class="product-price">
                        <?php if (!empty($product['discounted_price'])): ?>
                            <span class="price-was"><?= Html::money($product['price']) ?></span>
                            <span class="price-now"><?= Html::money($product['discounted_price']) ?></span>
                        <?php else: ?>
                            <span class="price-now"><?= Html::money($product['price']) ?></span>
                        <?php endif; ?>
                    </p>

                    <p class="product-description"><?= Html::e($product['description']) ?></p>

                    <div class="product-actions">
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                        </form>

                        <?php if (Auth::check() && (int) Auth::id() !== (int) $product['userID']): ?>
                            <button
                                type="button"
                                class="btn btn-ghost js-message-seller"
                                data-product-id="<?= (int) $product['id'] ?>"
                                data-seller-id="<?= (int) $product['userID'] ?>">
                                Message Seller
                            </button>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Conversation dialog, opened by the Message Seller buttons above. -->
<dialog id="message-dialog" class="dialog">
    <form method="dialog" class="dialog-close-form">
        <button class="dialog-close" aria-label="Close">&times;</button>
    </form>

    <h2>Message Seller</h2>
    <div id="message-thread" class="message-thread" aria-live="polite"></div>

    <form id="message-form" class="message-form">
        <input type="hidden" name="product_id" id="message-product-id">
        <input type="hidden" name="receiver_id" id="message-receiver-id">
        <label class="sr-only" for="message-body">Message</label>
        <textarea id="message-body" name="message" placeholder="Type your message" required></textarea>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</dialog>
