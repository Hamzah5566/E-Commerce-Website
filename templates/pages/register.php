<?php
declare(strict_types=1);
use SellitZA\Support\Html;
/** @var array<string, string> $fields */
?>
<section class="auth-card">
    <h1>Sign Up</h1>
    <form method="post" class="stacked-form">
        <label for="name">First name</label>
        <input type="text" id="name" name="name" value="<?= Html::e($fields['Name']) ?>" required>

        <label for="surname">Surname</label>
        <input type="text" id="surname" name="surname" value="<?= Html::e($fields['Surname']) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= Html::e($fields['Email']) ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="new-password">
        <small>At least 8 characters, including one uppercase letter.</small>

        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password">

        <button type="submit" class="btn btn-primary">Register</button>
    </form>
    <p class="auth-alt">Already have an account? <a href="login.php">Log in</a>.</p>
</section>
