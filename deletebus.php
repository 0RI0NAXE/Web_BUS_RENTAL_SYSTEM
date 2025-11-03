<?php
include 'config.php';

$bus_type = isset($_POST['bus_type']) ? mysqli_real_escape_string($conn, $_POST['bus_type']) : '';
$bus_id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($bus_type) && !empty($bus_id)) {
    $delete_query = "";

    switch ($bus_type) {
        case 'oscar':
            $delete_query = "DELETE FROM oscarbus WHERE id = '$bus_id'";
            break;

        case 'tanggo':
            $delete_query = "DELETE FROM tanggobus WHERE id = '$bus_id'";
            break;

        case 'yankee':
            $delete_query = "DELETE FROM yankeebus WHERE id = '$bus_id'";
            break;

        default:
            echo "Invalid bus type selected.";
            exit();
    }

    if (!empty($delete_query)) {
        if (mysqli_query($conn, $delete_query)) {
            echo '<script>
                    alert("Bus deleted successfully!");
                    window.location.href = "adminpage.php#bus-list-' . $bus_type . '";
                 </script>';
            exit();
        } else {
            echo '<p class="error-message">Error: ' . mysqli_error($conn) . '</p>';
        }
    }
} else {
    echo "Invalid request.";
}
?>