<?php
declare(strict_types=1);
use SellitZA\Support\Html;
/** @var array<string, mixed>|null $user */
?>
<section class="form-card">
    <h1>Edit Profile</h1>

    <?php if (!empty($user['image'])): ?>
        <img class="avatar" src="uploads/avatars/<?= Html::e($user['image']) ?>" alt="Your profile picture">
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="stacked-form">
        <label for="name">First name</label>
        <input type="text" id="name" name="name" value="<?= Html::e($user['Name'] ?? '') ?>" required>

        <label for="surname">Surname</label>
        <input type="text" id="surname" name="surname" value="<?= Html::e($user['Surname'] ?? '') ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= Html::e($user['Email'] ?? '') ?>" required>

        <label for="image">Profile picture</label>
        <input type="file" id="image" name="image" accept="image/*">

        <fieldset>
            <legend>Change password</legend>
            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password">

            <label for="new_password">New password</label>
            <input type="password" id="new_password" name="new_password" autocomplete="new-password">
            <small>Leave both blank to keep your existing password.</small>
        </fieldset>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</section>
