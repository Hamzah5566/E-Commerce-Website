<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\UserRepository;
use SellitZA\Support\Upload;
use SellitZA\Support\View;

$userId   = Auth::requireLogin();
$users    = new UserRepository();
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim((string) ($_POST['name'] ?? ''));
    $surname = trim((string) ($_POST['surname'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));

    $existing = $users->findByEmail($email);

    if ($name === '' || $surname === '' || $email === '') {
        $messages[] = 'Please fill in every field.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $messages[] = 'Please enter a valid email address.';
    } elseif ($existing !== null && (int) $existing['ID'] !== $userId) {
        $messages[] = 'That email address is already in use.';
    } else {
        $users->updateProfile($userId, ['Name' => $name, 'Surname' => $surname, 'Email' => $email]);

        $newPassword = (string) ($_POST['new_password'] ?? '');

        if ($newPassword !== '') {
            $current = (string) ($_POST['current_password'] ?? '');

            // Changing a password requires proving the current one.
            if ($users->verify($email, $current) === null) {
                $messages[] = 'Your current password is incorrect, so the password was not changed.';
            } elseif (strlen($newPassword) < 8) {
                $messages[] = 'Your new password must be at least 8 characters long.';
            } else {
                $users->updatePassword($userId, $newPassword);
                $messages[] = 'Your password has been updated.';
            }
        }

        if (($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            try {
                $users->updateAvatar($userId, Upload::storeImage($_FILES['image'], 'avatars'));
            } catch (RuntimeException $e) {
                $messages[] = $e->getMessage();
            }
        }

        if ($messages === []) {
            $messages[] = 'Your profile has been updated.';
        }
    }
}

View::render('profile', [
    'title'    => 'Edit Profile',
    'user'     => $users->find($userId),
    'messages' => $messages,
]);
