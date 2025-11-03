<?php
include 'config.php';

$message = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, md5($_POST['password']));

    // Check if the key "cpassword" exists in the $_POST array
    if (isset($_POST['cpassword'])) {
        $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

        $select = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die(mysqli_error($conn));

        if (mysqli_num_rows($select) > 0) {
            $message = 'user already exists';
        } else {
            if ($pass != $cpass) {
                $message = 'confirm password not matched!';
            } else {
                $insert = mysqli_query($conn, "INSERT INTO `users` (name, email, password) VALUES ('$name', '$email', '$pass')") or die('query failed');
                $message = 'user registered successfully!';
                // Redirect after displaying the message
                echo "<script>alert('$message'); window.location.href='mainpage.php';</script>";
                exit();
            }
        }
    } else {
        $message = 'cpassword not set in the form!';
    }
} else {
    $message = 'registration failed!';
}
?>