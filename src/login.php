<?php

$rememberMe = $_POST['remember-me'] ?? null;
if ($rememberMe) {
    session_set_cookie_params(60 * 60 * 24 * 30);
}

session_start();
require __DIR__ . '/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

    $isUserExists = $pdo->prepare('SELECT email FROM users WHERE email = :email');
    $isUserExists->execute([':email' => $email]);
    $existsEmail = $isUserExists->fetchColumn();

    if (empty($email) || empty($password)) {
        $errors[] = 'All fields are required';
    }
    if (!$existsEmail) {
        $errors[] = 'User with this adress email does not exists';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must have at least 6 characters';
    }

    if (count($errors) > 0) {
        views('login', ['errors' => $errors]);
        exit;
    } else {
        $hashedPassQuery = $pdo->prepare('SELECT password FROM users WHERE email = :email');
        $hashedPassQuery->execute([':email' => $email]);
        $hashedPass = $hashedPassQuery->fetchColumn();

        $verifyPass = password_verify($password, $hashedPass);
        if ($verifyPass && $existsEmail) {
            session_regenerate_id();
            $_SESSION['user'] = $existsEmail;
            header('Location: /dashboard');
            exit;
        }
    }
}
