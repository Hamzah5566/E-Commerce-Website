<?php
declare(strict_types=1);
use SellitZA\Support\Categories;
use SellitZA\Support\Html;
?>
<section class="form-card">
    <h1>List a Product</h1>
    <form method="post" enctype="multipart/form-data" class="stacked-form">
        <label for="title">Product name</label>
        <input type="text" id="title" name="title" required maxlength="120">

        <label for="image">Product image</label>
        <input type="file" id="image" name="image" accept="image/*" required>

        <label for="price">Price (rand)</label>
        <input type="number" id="price" name="price" min="1" step="0.01" required>

        <label for="discounted_price">Discounted price (optional)</label>
        <input type="number" id="discounted_price" name="discounted_price" min="0" step="0.01">

        <label for="categoryID">Category</label>
        <select id="categoryID" name="categoryID" required>
            <option value="">Select a category</option>
            <?php foreach (Categories::all() as $id => $category): ?>
                <option value="<?= (int) $id ?>"><?= Html::e($category['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="255" required></textarea>

        <button type="submit" class="btn btn-primary">Add the Product</button>
    </form>
</section>
