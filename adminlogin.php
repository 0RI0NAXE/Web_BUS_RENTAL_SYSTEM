<?php
include 'config.php'; 
session_start();

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $select = mysqli_query($conn, "SELECT * FROM `admin` WHERE email = '$email'") or die('Query failed: ' . mysqli_error($conn));

    if (mysqli_num_rows($select) > 0) {
        $row = mysqli_fetch_assoc($select);

        // Verify the hashed password
        if (password_verify($password, $row['password'])) {
            // Regenerate session ID
            session_regenerate_id(true);

            $_SESSION['user_id'] = $row['id'];
            header('location: adminpage.php'); 
            exit;
        } else {
            echo 'Login failed: Incorrect password!';
        }
    } else {
        echo 'Login failed: Incorrect email or password!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="assets/css/styleadminlogin.css">
</head>
<body>
    
    <header>
        <h1 class="bluebus">BlueBus-Admin Login</h1>
       </header>

    
    <!-- Your form with action set to the PHP file handling the login -->
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        
        <input type="submit" name="submit" value="Login">
    </form>

    <!-- Add any additional content or scripts here -->
</body>
</html>