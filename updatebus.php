<?php
// Include the configuration file
include "config.php";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $busType = $_POST["bus_type"];
    $busId = $_POST["id"];
    $driverName = $_POST["driver_name"];
    $driverContact = $_POST["driver_contact"];

    // Update the corresponding table based on the selected bus type
    $tableName = $busType . "bus";

    $sql = "UPDATE $tableName SET driver_name='$driverName', driver_contact='$driverContact' WHERE id='$busId'";

    if ($conn->query($sql) === TRUE) {
        // Display success message using JavaScript
        echo '<script>alert("Bus information updated successfully");</script>';
        // Redirect to adminpage#bus-list
        echo '<script>window.location.replace("adminpage.php#bus-list");</script>';
        exit(); // Ensure script stops executing after the redirect
    } else {
        echo "Error updating bus information: " . $conn->error;
    }
}

// Close the database connection (assuming $conn is defined in config.php)
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BlueBus - Admin Page</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@1,600&display=swap">
    <link rel="stylesheet" href="assets/css/styleaddbus.css">
    <link rel="icon" href="./favicon.ico" type="image/x-icon">
</head>

<body>

    <form action="updatebus.php" method="post">
        <div class="container">
            <label for="bus_type">Bus Type:</label>
            <select id="bus_type" name="bus_type" required>
                <option value="oscar">Oscar</option>
                <option value="tanggo">Tanggo</option>
                <option value="yankee">Yankee</option>
            </select><br>
            
            <label for="bus_id">Bus ID:</label>
            <input type="text" id="id" name="id" required><br>

            <label for="driver_name">Driver Name:</label>
            <input type="text" id="driver_name" name="driver_name" required><br>

            <label for="driver_contact">Driver Contact:</label>
            <input type="text" id="driver_contact" name="driver_contact" required><br>

            <button type="submit">Update Bus</button>
        </div>
    </form>

</body>
</html>