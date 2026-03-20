<?php
session_start();
if (!$_SESSION['user']) {
    header('Location: /login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Dashboard</title>
</head>

<body class="text-bg-dark container d-flex justify-content-center align-items-center min-vh-100">

    <div class="col-12 col-md-10 col-lg-8 col-xl-6">
        <form action="/logout">
            <button class="btn btn-primary w-100 py-2 fw-bold" type="submit">Logout</button>
        </form>
    </div>

</body>

</html>