<?php
// Include your database connection files for Oscar, Tanggo, and Yankee
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_type = mysqli_real_escape_string($conn, $_POST['bus_type']);
    $bus_name = mysqli_real_escape_string($conn, $_POST['bus_name']);
    $bus_number = mysqli_real_escape_string($conn, $_POST['bus_number']);
    $capacity = mysqli_real_escape_string($conn, $_POST['capacity']);
    $driver_name = mysqli_real_escape_string($conn, $_POST['driver_name']);
    $driver_contact = mysqli_real_escape_string($conn, $_POST['driver_contact']);

    $insert_query = "";

    // Depending on the selected bus type, set the appropriate insert query
    switch ($bus_type) {
        case 'oscar':
            $insert_query = "INSERT INTO oscarbus (bus_name, bus_number, capacity, driver_name, driver_contact) 
                            VALUES ('$bus_name', '$bus_number', '$capacity', '$driver_name', '$driver_contact')";
            break;

        case 'tanggo':
            $insert_query = "INSERT INTO tanggobus (bus_name, bus_number, capacity, driver_name, driver_contact) 
                            VALUES ('$bus_name', '$bus_number', '$capacity', '$driver_name', '$driver_contact')";
            break;

        case 'yankee':
            $insert_query = "INSERT INTO yankeebus (bus_name, bus_number, capacity, driver_name, driver_contact) 
                             VALUES ('$bus_name', '$bus_number', '$capacity', '$driver_name', '$driver_contact')";
            break;

        default:
            echo "Invalid bus type selected.";
            break;
    }

    if (!empty($insert_query)) {
        if (mysqli_query($conn, $insert_query)) {
            // JavaScript confirmation message
            echo '<script>
                    alert("Bus added successfully!");
                    window.location.href = "adminpage.php#bus-list";
                 </script>';
            exit(); // Ensure that no further code is executed after the JavaScript redirection
        } else {
            echo '<p class="error-message">Error: ' . mysqli_error($conn) . '</p>';
        }
    }
}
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

    <form action="addbus.php" method="post">
        <div class="container">
        <label for="bus_type">Bus Type:</label>
        <select id="bus_type" name="bus_type" required>
            <option value="oscar">Oscar</option>
            <option value="tanggo">Tanggo</option>
            <option value="yankee">Yankee</option>
        </select><br>

        <label for="bus_name">Bus Name:</label>
        <input type="text" id="bus_name" name="bus_name" required><br>

        <label for="bus_number">Bus Number:</label>
        <input type="text" id="bus_number" name="bus_number" required><br>

        <label for="capacity">Capacity:</label>
        <input type="number" id="capacity" name="capacity" required><br>

        <label for="driver_name">Driver Name:</label>
        <input type="text" id="driver_name" name="driver_name" required><br>

        <label for="driver_contact">Driver Contact:</label>
        <input type="text" id="driver_contact" name="driver_contact" required><br>

        <button type="submit">Add Bus</button>
        </div>
    </form>

</body>
</html>
