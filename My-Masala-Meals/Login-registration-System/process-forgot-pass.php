<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);

    if (empty($email)) {
        echo "Email is required!";
        exit();
    }

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // You can implement sending an email here.
        echo "A password reset link has been sent to your email.";
    } else {
        echo "Email not found in our system.";
    }
} else {
    echo "Invalid request!";
}
?>
