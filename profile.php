<?php
session_start();
include "db.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$message = "";
$user_id = (int)$_SESSION['user_id'];

if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid name and email.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email=? AND id<>?");
        mysqli_stmt_bind_param($check, "si", $email, $user_id);
        mysqli_stmt_execute($check);
        $exists = mysqli_stmt_get_result($check);
        if (mysqli_num_rows($exists) > 0) {
            $message = "This email is already in use.";
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET name=?, email=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['user_name'] = $name;
                $message = "Profile updated successfully.";
            } else { $message = "Unable to update profile."; }
        }
    }
}

$stmt = mysqli_prepare($conn, "SELECT name,email,created_at FROM users WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Profile - Apple Clone</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "navbar.php"; ?>
<section class="form-page"><div class="form-box">
<p class="eyebrow">Account</p><h1>Your Profile</h1><p class="muted">Manage your Apple Clone account details.</p>
<?php if($message): ?><div class="success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<form method="post">
<label>Full Name</label><input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
<label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
<label>Member Since</label><input type="text" value="<?php echo htmlspecialchars($user['created_at']); ?>" disabled>
<button class="send-btn" name="update_profile">Save Changes</button>
</form>
<a class="back-link" href="orders.php">View Order History →</a>
</div></section>
<?php include "footer.php"; ?>
</body></html>
