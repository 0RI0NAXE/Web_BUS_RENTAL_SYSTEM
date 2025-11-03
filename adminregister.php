<?php
include 'config.php';

$message = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if the key "cpassword" exists in the $_POST array
    if (isset($_POST['cpassword'])) {
        $confirmPassword = mysqli_real_escape_string($conn, $_POST['cpassword']);

        $select = mysqli_query($conn, "SELECT * FROM `admin` WHERE email = '$email'") or die(mysqli_error($conn));

        if (mysqli_num_rows($select) > 0) {
            $message = 'User already exists';
        } else {
            if ($password != $confirmPassword) {
                $message = 'Confirm password not matched!';
            } else {
                // Hash the password using bcrypt
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                $insert = mysqli_query($conn, "INSERT INTO `admin` (name, email, password) VALUES ('$name', '$email', '$hashedPassword')") or die('Query failed');
                $message = 'User registered successfully!';
                // Redirect after displaying the message
                echo "<script>alert('$message'); window.location.href='adminlogin.php';</script>";
                exit();
            }
        }
    } else {
        $message = 'Confirm password not set in the form!';
    }
} else {
    $message = 'Registration failed!';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="assets/css/styleadminregister.css">
</head>
<body>

    <header>
        <h1 class="bluebus">BlueBus-Admin Register</h1>
       </header>

    <!-- Your form with action set to the PHP file handling the registration -->
    <form action="adminregister.php" method="post">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="cpassword">Confirm Password:</label>
        <input type="password" id="cpassword" name="cpassword" required>

        <input type="submit" name="submit" value="Register">
    </form>

    <!-- Add any additional content or scripts here -->
</body>
</html>