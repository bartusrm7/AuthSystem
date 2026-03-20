<?php
$errors = $errors ?? [];
?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Sign In</title>
</head>

<body class="text-bg-dark container d-flex justify-content-center align-items-center min-vh-100">

    <div class="col-12 col-md-10 col-lg-8 col-xl-6">
        <main class="form-signin w-100 m-auto">
            <form action="/sign-in" method="post">
                <h1 class="h3 mb-3 fw-normal text-center">Please sign in</h1>
                <div class="form-floating mb-2"> <input type="email" name="email" class="form-control" id="floatingEmail" placeholder=""> <label for="floatingEmail">Email address</label> </div>
                <div class="form-floating mb-2"> <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password"> <label for="floatingPassword">Password</label> </div>
                <div class="form-check text-start my-3"> <input class="form-check-input" type="checkbox" name="remember-me" value="remember-me" id="rememberMeBtn">
                    <label class="form-check-label" for="rememberMeBtn"> Remember me </label>
                </div>
                <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
            </form>

            <?php if (count($errors) > 0): ?>
                <div class="mt-3">
                    <?php foreach ($errors as $error): ?>
                        <div class="text-danger fw-bold"><?= $error ?></div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>

            <div class="mt-5">
                <p class="text-center">If you do not have an account</p>
                <a href="/registration" class="btn btn-primary w-100 py-2" type="button">Sign up</a>
            </div>
        </main>
    </div>

</body>

</html>