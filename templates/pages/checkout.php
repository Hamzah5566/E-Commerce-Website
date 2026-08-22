<?php
declare(strict_types=1);
use SellitZA\Support\Html;
/** @var array<int, array<string, mixed>> $items */
/** @var float $total */
/** @var array<string, mixed>|null $user */
?>
<h1 class="page-heading">Checkout</h1>

<p class="notice">Please ensure you have confirmed the delivery location or shipping details with
   the seller before placing your order.</p>

<div class="checkout-layout">
    <form method="post" class="stacked-form checkout-form">
        <h2>Personal Details</h2>
        <div class="field-row">
            <div><label for="name">First name *</label>
                <input type="text" id="name" name="name"
                       value="<?= Html::e($user['Name'] ?? '') ?>" required></div>
            <div><label for="surname">Surname *</label>
                <input type="text" id="surname" name="surname"
                       value="<?= Html::e($user['Surname'] ?? '') ?>" required></div>
        </div>
        <div class="field-row">
            <div><label for="email">Email *</label>
                <input type="email" id="email" name="email"
                       value="<?= Html::e($user['Email'] ?? '') ?>" required></div>
            <div><label for="phone">Phone number *</label>
                <input type="tel" id="phone" name="phone" required></div>
        </div>

        <h2>Shipping Details</h2>
        <label for="street">Street *</label>
        <input type="text" id="street" name="street" required>

        <label for="apartment">Apartment or unit (optional)</label>
        <input type="text" id="apartment" name="apartment">
        <div class="field-row">
            <div><label for="suburb">Suburb *</label>
                <input type="text" id="suburb" name="suburb" required></div>
            <div><label for="city">City *</label>
                <input type="text" id="city" name="city" required></div>
        </div>
        <div class="field-row">
            <div><label for="province">Province</label>
                <input type="text" id="province" name="province"></div>
            <div><label for="postal">Postal code *</label>
                <input type="text" id="postal" name="postal" required></div>
        </div>

        <label for="country">Country *</label>
        <input type="text" id="country" name="country" value="South Africa" required>

        <h2>Payment Method</h2>
        <label for="payment">Select payment method</label>
        <select id="payment" name="payment">
            <option value="cash on delivery">Cash on Delivery</option>
        </select>

        <button type="submit" class="btn btn-primary">Confirm Order</button>
    </form>

    <aside class="order-summary">
        <h2>Your Order</h2>
        <ul>
            <?php foreach ($items as $item): ?>
                <li><span><?= Html::e($item['Name']) ?></span>
                    <span><?= Html::money($item['Price']) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <p class="cart-total">Total: <strong><?= Html::money($total) ?></strong></p>
    </aside>
</div>
