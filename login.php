<?php

session_start();

include "db.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, name, email, password FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit();

        } else {

            $message = "Incorrect password.";

        }

    } else {

        $message = "User not found. Please register first.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Apple - Sign In</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="login-body">

<div class="login-container">

    <div class="apple-logo"></div>

    <h1>Sign in to Apple Clone</h1>

    <p class="login-subtitle">
        Use your account to continue
    </p>

    <?php if ($message != "") { ?>

        <div class="error">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Email address"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit" name="login">
            Sign In
        </button>

    </form>

    <p class="register-text">

        Don't have an account?

        <a href="register.php">
            Create Account
        </a>

    </p>

</div>

</body>

</html>