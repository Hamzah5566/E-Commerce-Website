<?php
declare(strict_types=1);
use SellitZA\Support\Html;
/** @var string $email */
?>
<section class="auth-card">
    <h1>Log In</h1>
    <form method="post" class="stacked-form">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= Html::e($email) ?>" required autocomplete="email">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <button type="submit" class="btn btn-primary">Log In</button>
    </form>
    <p class="auth-alt">Do not have an account? <a href="register.php">Register here</a>.</p>
</section>
