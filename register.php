<?php

session_start();

include "db.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";
$success = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";

    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);

        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {

            $message = "Email is already registered.";

        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: login.php");
                exit();

            } else {

                $message = "Registration failed.";

            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Apple - Create Account</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="login-body">

<div class="login-container">

    <div class="apple-logo"></div>

    <h1>Create Account</h1>

    <p class="login-subtitle">
        Join Apple Clone
    </p>

    <?php if ($message != "") { ?>

        <div class="error">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="Full Name"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email address"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password (minimum 6 characters)"
            required
        >

        <button type="submit" name="register">
            Create Account
        </button>

    </form>

    <p class="register-text">

        Already have an account?

        <a href="login.php">
            Sign In
        </a>

    </p>

</div>

</body>

</html>