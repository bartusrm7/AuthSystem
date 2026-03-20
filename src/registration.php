<?php

require __DIR__ . '/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

    $stmt = $pdo->prepare('SELECT email FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $isUserExists = $stmt->fetchColumn();

    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = 'All fields are required';
    }
    if (strlen($name) < 6) {
        $errors[] = 'Name must have at least 6 characters';
    }
    if ($isUserExists) {
        $errors[] = 'User with this adress email already exists';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must have at least 6 characters';
    }

    if (count($errors) > 0) {
        views('registration', ['errors' => $errors]);
        exit;
    } else {
        if (!$isUserExists) {
            $hashPass = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users(name, email, password) VALUES(:name, :email, :password)');
            $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hashPass]);
            header('Location: /login');
            exit;
        }
    }
}
