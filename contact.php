<?php

session_start();

include "db.php";

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

$message = "";

if (isset($_POST['send'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $msg = trim($_POST['message']);

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO contacts (name, email, message)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $name,
        $email,
        $msg
    );

    if (mysqli_stmt_execute($stmt)) {

        $message = "Your message has been sent successfully.";

    } else {

        $message = "Unable to send your message.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact - Apple Clone</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<?php include "navbar.php"; ?>


<section class="contact-section">

    <div class="contact-box">

        <h1>
            Contact Us
        </h1>

        <p>
            Have a question? Send us a message.
        </p>


        <?php if ($message != "") { ?>

            <div class="success">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <form method="POST">

            <input
                type="text"
                name="name"
                placeholder="Your Name"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Your Email"
                required
            >

            <textarea
                name="message"
                placeholder="Your Message"
                required
            ></textarea>

            <button
                type="submit"
                name="send"
                class="send-btn"
            >
                Send Message
            </button>

        </form>

    </div>

</section>


<?php include "footer.php"; ?>