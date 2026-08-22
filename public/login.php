<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use SellitZA\Auth;
use SellitZA\Repository\UserRepository;
use SellitZA\Support\View;

if (Auth::check()) {
    header('Location: index.php');
    exit;
}

$messages = [];
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $messages[] = 'Please enter both your email and your password.';
    } else {
        $user = (new UserRepository())->verify($email, $password);

        if ($user === null) {
            // Deliberately vague: revealing which field was wrong helps attackers
            // confirm which email addresses are registered.
            $messages[] = 'Incorrect email or password.';
        } else {
            Auth::login((int) $user['ID']);
            header('Location: index.php');
            exit;
        }
    }
}

View::render('login', [
    'title'    => 'Log In',
    'messages' => $messages,
    'email'    => $email,
]);
