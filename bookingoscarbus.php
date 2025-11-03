<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oscar Bus Booking</title>
</head>
<body>

<h2>Oscar Bus Booking</h2>

<?php
// Include your config file
include('config.php');
include('profile.php');

// Check if user_id is set
if(isset($user_id)){
    $select = mysqli_query($conn, "SELECT * FROM `users` WHERE id = '$user_id'") or die('query failed');
    if(mysqli_num_rows($select) > 0){
        $fetch = mysqli_fetch_assoc($select);
    }
}
?>

<form action="process_bookingoscar.php" method="post">
    <label for="name">Name</label>
    <input type="text" id="name" name="id" value="<?php echo $fetch['name']; ?>" readonly>

    <label for="bus_id">Select Bus:</label>
    <select id="bus_id" name="bus_id" required>
        <?php
        // Fetch data from the oscarbus table
        $bus_query = mysqli_query($conn, "SELECT id, bus_name FROM oscarbus") or die('Bus query failed');

        // Check if there are any rows in the result
        if(mysqli_num_rows($bus_query) > 0){
            while($bus = mysqli_fetch_assoc($bus_query)){
                // Output an option for each bus
                echo '<option value="' . $bus['id'] . '">' . $bus['bus_name'] . '</option>';
            }
        } else {
            // If no buses are found
            echo '<option value="" disabled>No buses available</option>';
        }
        ?>
    </select>

    <label for="route_id">Select Route:</label>
    <select id="route_id" name="route_id" required onchange="updatePrice()">
        <?php
        // Fetch data from the oscar_routes table
        $route_query = mysqli_query($conn, "SELECT route_id, route_name, price FROM oscar_routes") or die('Route query failed');

        // Check if there are any rows in the result
        if(mysqli_num_rows($route_query) > 0){
            while($route = mysqli_fetch_assoc($route_query)){
                // Output an option for each route
                echo '<option value="' . $route['route_id'] . '" data-price="' . $route['price'] . '">' . $route['route_name'] . '</option>';
            }
        } else {
            // If no routes are found
            echo '<option value="" disabled>No routes available</option>';
        }
        ?>
    </select>

    <label for="price">Price(RM):</label>
    <input type="text" id="price" name="price" value="" readonly>

    <label for="departure_date">Departure Date:</label>
    <input type="date" id="departure_date" name="departure_date" required>

    <label for="return_date">Return Date:</label>
    <input type="date" id="return_date" name="return_date" required>

    <label for="PickupTime">Pickup Time:</label>
    <input type="text" id="PickupTime" name="PickupTime" pattern="(?:[01]\d|2[0-3]):[0-5]\d" placeholder="HH:mm" required>

    <label for="ReturnTime">Return Time:</label>
    <input type="text" id="ReturnTime" name="ReturnTime" pattern="(?:[01]\d|2[0-3]):[0-5]\d" placeholder="HH:mm" required>

    <label for="PickupAddress">Pickup Address:</label>
    <input type="text" id="PickupAddress" name="PickupAddress" required>

    <label for="DestinationAddress">Destination Address:</label>
    <input type="text" id="DestinationAddress" name="DestinationAddress" required>

    <button type="submit">Submit Booking</button>

    <script>
        function updatePrice() {
            var routeSelect = document.getElementById("route_id");
            var priceInput = document.getElementById("price");

            // Get the selected route's price
            var selectedOption = routeSelect.options[routeSelect.selectedIndex];
            var routePrice = selectedOption.getAttribute("data-price");

            // Set the price input value
            priceInput.value = routePrice;
        }
    </script>
</form>

</body>
</html>