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
$fields   = ['Name' => '', 'Surname' => '', 'Email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields['Name']    = trim((string) ($_POST['name'] ?? ''));
    $fields['Surname'] = trim((string) ($_POST['surname'] ?? ''));
    $fields['Email']   = trim((string) ($_POST['email'] ?? ''));
    $password          = (string) ($_POST['password'] ?? '');
    $confirmPassword   = (string) ($_POST['confirm_password'] ?? '');

    $users = new UserRepository();

    if ($fields['Name'] === '' || $fields['Surname'] === '' || $fields['Email'] === '') {
        $messages[] = 'Please fill in every field.';
    } elseif (!filter_var($fields['Email'], FILTER_VALIDATE_EMAIL)) {
        $messages[] = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $messages[] = 'Your password must be at least 8 characters long.';
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $messages[] = 'Your password must contain at least one uppercase letter.';
    } elseif ($password !== $confirmPassword) {
        $messages[] = 'The two passwords do not match.';
    } elseif ($users->emailExists($fields['Email'])) {
        $messages[] = 'That email address is already registered.';
    } else {
        $userId = $users->create($fields + ['Password' => $password]);
        Auth::login($userId);
        header('Location: index.php');
        exit;
    }
}

View::render('register', [
    'title'    => 'Sign Up',
    'messages' => $messages,
    'fields'   => $fields,
]);
