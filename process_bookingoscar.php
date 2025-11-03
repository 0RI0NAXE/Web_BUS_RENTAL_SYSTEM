<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $bus_id = isset($_POST['bus_id']) ? (int)$_POST['bus_id'] : 0;
    $route_id = isset($_POST['route_id']) ? (int)$_POST['route_id'] : 0;
    $departure_date = isset($_POST['departure_date']) ? mysqli_real_escape_string($conn, $_POST['departure_date']) : '';
    $return_date = isset($_POST['return_date']) ? mysqli_real_escape_string($conn, $_POST['return_date']) : '';
    $PickupTime = isset($_POST['PickupTime']) ? mysqli_real_escape_string($conn, $_POST['PickupTime']) : '';
    $ReturnTime = isset($_POST['ReturnTime']) ? mysqli_real_escape_string($conn, $_POST['ReturnTime']) : '';
    $PickupAddress = isset($_POST['PickupAddress']) ? mysqli_real_escape_string($conn, $_POST['PickupAddress']) : '';
    $DestinationAddress = isset($_POST['DestinationAddress']) ? mysqli_real_escape_string($conn, $_POST['DestinationAddress']) : '';

    $price_query = mysqli_prepare($conn, "SELECT price FROM oscar_routes WHERE route_id = ?");
    mysqli_stmt_bind_param($price_query, "i", $route_id);
    mysqli_stmt_execute($price_query);
    $result = mysqli_stmt_get_result($price_query);

    if ($result) {
        $price_row = mysqli_fetch_assoc($result);
        $price = $price_row['price'];

        $insert_query = mysqli_prepare($conn, "INSERT INTO oscar_bookings (id, bus_id, route_id, departure_date, return_date, PickUpTime, ReturnTime, PickupAddress, DestinationAddress, price)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert_query, "iiissssssd", $user_id, $bus_id, $route_id, $departure_date, $return_date, $PickupTime, $ReturnTime, $PickupAddress, $DestinationAddress, $price);
        $insert_result = mysqli_stmt_execute($insert_query);

        if ($insert_result) {
            echo '<script>alert("Booking successful!");</script>';
        } else {
            echo '<script>alert("Error: ' . mysqli_error($conn) . '");</script>';
        }
    } else {
        echo '<script>alert("Error fetching price: ' . mysqli_error($conn) . '");</script>';
    }

    mysqli_close($conn);
    header('Location: userpage.php');
    exit();
} else {
    header('Location: userpage.php');
    exit();
}

?>