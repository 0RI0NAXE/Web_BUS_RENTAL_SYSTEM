<?php
// Include your common database connection file
include 'config.php';

// Fetch buses from Oscar database
$select_oscar_bus = mysqli_query($conn, "SELECT * FROM `oscarbus`") or die('Oscar query failed');

// Fetch buses from Tanggo database
$select_tanggo_bus = mysqli_query($conn, "SELECT * FROM `tanggobus`") or die('Tanggo query failed');

// Fetch buses from Yankee database
$select_yankee_bus = mysqli_query($conn, "SELECT * FROM `yankeebus`") or die('Yankee query failed');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BlueBus - Admin Page</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@1,600&display=swap">
    <link rel="stylesheet" href="assets/css/styleadminpage.css">
    <link rel="icon" href="./favicon.ico" type="image/x-icon">
</head>

<body>

    <?php include 'adminprofile.php'; ?>

    <div class="overlay" id="overlay"></div>
    <div class="adminprofile-popup" id="adminprofilePopup">
        <span class="close-btn" onclick="closeProfileForm()">&times;</span>
        <form action="adminupdate_profile.php" method="post">
            <h2>Admin Profile</h2>
            <?php
            $select = mysqli_query($conn, "SELECT * FROM `admin` WHERE id = '$user_id'") or die('query failed');
            if (mysqli_num_rows($select) > 0) {
                $fetch = mysqli_fetch_assoc($select);
            }
            ?>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo $fetch['name']; ?>" readonly>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $fetch['email']; ?>" readonly>

            <button type="submit" class="btn">Update Profile</button>
        </form>
        <a href="adminlogin.php" class="delete-btn">Logout</a>
    </div>

    <header>
        <h1 class="bluebus">BlueBus-Admin</h1>
        <nav class="navigation">
            <a href="#home">Home</a>
            <a href="#bus-list-oscar">Oscar Bus</a>
            <a href="#bus-list-tanggo">Tanggo Bus</a>
            <a href="#bus-list-yankee">Yankee Bus</a>
            <button class="btnProfile-popup" onclick="openProfileForm()">Profile</button>
        </nav>
    </header>

    <main>
        <article>

        <section class="home" id="home" style="background: url('./assets/images/homepagebus.jpg') no-repeat center/cover;">
                <div class="homepage">
                    <h2><span>TOWARD EVERY</span></h2>
                    <h1><span>DIRECTION</span></h1>
                    <p>Discover the ease and comfort of travel with BlueBus. We specialize in 
                       providing reliable and luxurious transportation solutions for groups
                       of all sizes. Whether you're planning a corporate event, schooltrip,
                       wedding transportation, or a group excursion, we have the perfect 
                       fleet of charter buses to
                       meet your needs.</p>
                </div>
            </section>


            <!-- Display Oscar Buses -->
            <section class="bus-list oscar" id="bus-list-oscar">
                <div class="container">
                    <h2>Oscar Bus List</h2>
                    <button class="btn-add-bus" onclick="location.href='addbus.php'">Add Bus</button>
                    <button class="btn-update-bus" onclick="location.href='updatebus.php'">Update Bus</button>

                    <?php
                    // Check if there are buses in the Oscar database
                    if (mysqli_num_rows($select_oscar_bus) > 0) {
                    ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Bus Name</th>
                                        <th>Bus Number</th>
                                        <th>Capacity</th>
                                        <th>Driver Name</th>
                                        <th>Driver Contact</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Loop through each bus and display its information
                                    while ($bus = mysqli_fetch_assoc($select_oscar_bus)) {
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($bus['id']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['capacity']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['driver_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['driver_contact']); ?></td>
                                            <td>
                                                <form action="deletebus.php" method="post">
                                                    <input type="hidden" name="bus_type" value="oscar">
                                                    <input type="hidden" name="id" value="<?php echo $bus['id']; ?>">
                                                    <button type="submit">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    } else {
                        // Display a message if no Oscar buses are found
                        echo '<p>No Oscar buses found.</p>';
                    }
                    ?>
                </div>
            </section>

            <!-- Display Tanggo Buses -->
            <section class="bus-list tanggo" id="bus-list-tanggo">
                <div class="container">
                    <h2>Tanggo Bus List</h2>
                    <button class="btn-add-bus" onclick="location.href='addbus.php'">Add Bus</button>
                    <button class="btn-update-bus" onclick="location.href='updatebus.php'">Update Bus</button>

                    <?php
                    // Check if there are buses in the Tanggo database
                    if (mysqli_num_rows($select_tanggo_bus) > 0) {
                    ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Bus Name</th>
                                        <th>Bus Number</th>
                                        <th>Capacity</th>
                                        <th>Driver Name</th>
                                        <th>Driver Contact</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Loop through each bus and display its information
                                    while ($bus = mysqli_fetch_assoc($select_tanggo_bus)) {
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($bus['id']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['capacity']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['driver_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['driver_contact']); ?></td>
                                            <td>
                                                <form action="deletebus.php" method="post">
                                                    <input type="hidden" name="bus_type" value="tanggo">
                                                    <input type="hidden" name="id" value="<?php echo $bus['id']; ?>">
                                                    <button type="submit">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    } else {
                        // Display a message if no Tanggo buses are found
                        echo '<p>No Tanggo buses found.</p>';
                    }
                    ?>
                </div>
            </section>

            <!-- Display Yankee Buses -->
            <section class="bus-list yankee" id="bus-list-yankee">
                <div class="container">
                    <h2>Yankee Bus List</h2>
                    <button class="btn-add-bus" onclick="location.href='addbus.php'">Add Bus</button>
                    <button class="btn-update-bus" onclick="location.href='updatebus.php'">Update Bus</button>

                    <?php
                    // Check if there are buses in the Yankee database
                    if (mysqli_num_rows($select_yankee_bus) > 0) {
                    ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Bus Name</th>
                                        <th>Bus Number</th>
                                        <th>Capacity</th>
                                        <th>Driver Name</th>
                                        <th>Driver Contact</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Loop through each bus and display its information
                                    while ($bus = mysqli_fetch_assoc($select_yankee_bus)) {
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($bus['id']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['bus_number']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['capacity']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['driver_name']); ?></td>
                                            <td><?php echo htmlspecialchars($bus['driver_contact']); ?></td>
                                            <td>
                                                <form action="deletebus.php" method="post">
                                                    <input type="hidden" name="bus_type" value="yankee">
                                                    <input type="hidden" name="id" value="<?php echo $bus['id']; ?>">
                                                    <button type="submit">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    } else {
                        // Display a message if no Yankee buses are found
                        echo '<p>No Yankee buses found.</p>';
                    }
                    ?>
                </div>
            </section>

        </article>
    </main>

    <script src="./assets/js/script.js"></script>
    <script>
        function openProfileForm() {
            document.getElementById("overlay").style.display = "block";
            document.getElementById("adminprofilePopup").style.display = "block";
        }

        function closeProfileForm() {
            document.getElementById("overlay").style.display = "none";
            document.getElementById("adminprofilePopup").style.display = "none";
        }

        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({
                behavior: 'smooth'
            });
        }

        document.addEventListener("DOMContentLoaded", function () {
            var btnProfilePopup = document.querySelector(".btnProfile-popup");

            if (btnProfilePopup) {
                btnProfilePopup.addEventListener("click", function () {
                    openProfileForm();
                });
            }
        });
    </script>
</body>

</html>
