<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BlueBus - Your Transportation Partner</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styleuserpage.css">
    <link rel="icon" href="./favicon.ico" type="image/x-icon">
</head>
<body>

<?php include 'profile.php'; ?>

<div class="overlay" id="overlay"></div>
<div class="profile-popup" id="profilePopup">
    <span class="close-btn" onclick="closeProfileForm()">&times;</span>
    <form action="update_profile.php" method="post">
        <h2>Profile</h2>
        <?php
             $select = mysqli_query($conn, "SELECT * FROM `users` WHERE id = '$user_id'") or die('query failed');
             if(mysqli_num_rows($select) > 0){
                $fetch = mysqli_fetch_assoc($select);
             }
          ?>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo $fetch['name']; ?>" readonly>
        
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $fetch['email']; ?>" readonly>
        
        <!-- Add more fields as needed -->

        <button type="submit" class="btn">Update Profile</button>
    </form>
    <a href="mainpage.php" class="delete-btn">Logout</a>

</div>


    <header>
        <h1 class="bluebus">BlueBus</h1>
        <nav class="navigation">
            <a href="#home">Home</a>
            <a href="#service">Service</a>
            <a href="contact.html" target="_blank">Contact</a>
            <button class="btnProfile-popup">Profile</button>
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
                    <a href="#service" class="btn">BOOK NOW</a>
                </div>
              </section>   

              <section class="section_service" id="service" aria-label="service">
    <div class="container">

        <p class="section subtitle">All Services</p>

        <h2 class="h2 section-title">Trusted For Our Service</h2>

        <p class="section-text">
            Sed ut perspiciatis unde omnis iste natus error volup tatem accusantium dolorem que laudantium,
            totam inventore.
        </p>

        <ul class="service-list grid-list">

            <li>
                <div class="service-card">

                    <div class="card-icon">
                        <img src="./assets/images/oscar-icon.png" width="150" height="130" loading="lazy" alt="Truck">
                    </div>

                    <h3 class="h3 card-title">
                        <span class="span">01</span> OSCAR
                    </h3>

                    <p class="card-text">
                        Our aim is to optimize and improve your supply chain so that we can give you the best service.
                    </p>

                    <a href="servicepage.html" class="btn-link" target="_blank">
                        <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
                        <span class="span">View Detail</span>
                    </a>

                    <!-- New "Book Now" Button -->
                    <a href="bookingoscarbus.php" class="btn-link" target="_blank">
                        <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
                        <span class="span">Book Now</span>
                    </a>

                </div>
            </li>
                    
                                <li>
                                  <div class="service-card">
                    
                                    <div class="card-icon">
                                      <img src="./assets/images/tanggo-icon.png" width="150" height="130" loading="lazy" alt="Ship">
                                    </div>
                    
                                    <h3 class="h3 card-title">
                                      <span class="span">02</span> TANGGO
                                    </h3>
                    
                                    <p class="card-text">
                                      Our aim is to optimize and improve your supply chain so that we can give you the best service.
                                    </p>
                    
                                    <a href="servicepage.html" class="btn-link" target="_blank">
                                      <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
                                      <span class="span">View Detail</span>
                                  </a>

                                  <!-- New "Book Now" Button -->
                                  <a href="booknow.html" class="btn-link" target="_blank">
                                        <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
                                        <span class="span">Book Now</span>
                                    </a>
                    
                                  </div>
                                </li>
                    
                                <li>
                                  <div class="service-card">
                    
                                    <div class="card-icon">
                                      <img src="./assets/images/yankee-icon.png" width="200" height="130" loading="lazy" alt="Airplane">
                                    </div>
                    
                                    <h3 class="h3 card-title">
                                      <span class="span">03</span> YANKEE
                                    </h3>
                    
                                    <p class="card-text">
                                      Our aim is to optimize and improve your supply chain so that we can give you the best service.
                                    </p>
                    
                                    <a href="servicepage.html" class="btn-link" target="_blank">
                                      <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
                                      <span class="span">View Detail</span>
                                  </a>

                                   <!-- New "Book Now" Button -->
                                    <a href="booknow.html" class="btn-link" target="_blank">
                                        <ion-icon name="chevron-forward" aria-hidden="true"></ion-icon>
                                        <span class="span">Book Now</span>
                                    </a>
                    
                                  </div>
                                </li>
                    
                    
                              </ul>



                        </div>
                   </section>
                   <section class="footer-section" aria-label="footer">
                      <div class="container">
                        <footer class="footer-distributed">
                          <div class="footer-left">
                            <h3>BlueBus<span>Toward Every Direction</span></h3>
                      
                            <p class="footer-links">
                              <a href="#home">Home</a>
                              <a href="#about">About</a>
                              <a href="#service">Service</a>
                              <a href="contact.html">Contact</a>
                            </p>
                      
                            <p class="footer-company-name">Copyright © 2024<strong>BlueBus</strong> All rights reserved</p>
                          </div>
                      
                          <div class="footer-center">
                            <div>
                              <i class="fas fa-map-marker"></i>
                              <p><span>Wilayah Persekutuan Kuala Lumpur</span> Kuala Lumpur</p>
                            </div>
                            <div>
                              <i class="fas fa-phone"></i>
                              <p>+60123456789</p>
                            </div>
                            <div>
                              <i class="fas fa-envelope"></i>
                              <p><a href="mailto:bluebus@gmail.com">bluebus@gmail.com</a></p>
                            </div>
                          </div>
                      
                          <div class="footer-right">
                            <p class="footer-company-about">
                              <span>About the company</span>
                              <strong>BlueBus</strong> is the perfect fleet of charter buses to meet your needs.
                            </p>
                            <div class="footer-icons">
                              <a href="#"><i class="fab fa-facebook"></i></a>
                              <a href="#"><i class="fab fa-instagram"></i></a>
                              <a href="#"><i class="fab fa-linkedin"></i></a>
                              <a href="#"><i class="fab fa-twitter"></i></a>
                              <a href="#"><i class="fab fa-youtube"></i></a>
                            </div>
                          </div>
                        </footer>
                      </div>
                    </section>
              
            </article>
        </main>

    <script src="./assets/js/script.js"></script>

    <script>
        function openProfileForm() {
        document.getElementById("overlay").style.display = "block";
        document.getElementById("profilePopup").style.display = "block";
        }

        function closeProfileForm() {
        document.getElementById("overlay").style.display = "none";
        document.getElementById("profilePopup").style.display = "none";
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
