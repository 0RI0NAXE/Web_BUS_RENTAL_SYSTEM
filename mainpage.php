<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BlueBus - Your Transportation Partner</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="./favicon.ico" type="image/x-icon">
</head>

<body>

<?php include 'login.php'; ?>

<div class="overlay" id="overlay"></div>
<div class="login-popup" id="loginPopup">
    <span class="close-btn" onclick="closeLoginForm()">&times;</span>
    <h2>Login</h2>
    <form action="login.php" method="post" onsubmit="validateLogin(); return false;">

        <input type="email" name="email" placeholder="enter email" class="box" required>
        <input type="password" name="password" placeholder="enter password" class="box" required>

        <input type="submit" name="submit" value="login now" class="btn">
    </form>

    <p>Don't have an account? <a href="#" onclick="openRegistrationForm()">Register</a></p>
</div>

<?php include 'register.php'; ?>

<div class="overlay" id="registrationOverlay"></div>
<div class="registration-popup" id="registrationPopup">
    <span class="close-btn" onclick="closeRegistrationForm()">&times;</span>
    <h2>Register</h2>
    <form action = "register.php" method="post" enctype="multipart/form-data" onsubmit="validateRegistration(); return false;">
         <input type="text" name="name"  placeholder="enter username" class="box" required>
        <input type="email" name="email" placeholder="enter email" class="box" required>
        <input type="password" name="password" placeholder="enter password" class="box" required>
        <input type="password" name="cpassword" placeholder="confirm password" class="box" required>

        <input type="submit" name="submit" value="register now" class="btn">
    </form>

    <p>Already have an account? <a href="#" onclick="openLoginForm()">Login</a></p>
</div>








    <header>
        <h1 class="bluebus">BlueBus</h1>
        <nav class="navigation">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#service">Service</a>
            <a href="contact.html" target="_blank">Contact</a>
            <button class="btnLogin-popup" onclick="openLoginForm()">Login</button>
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
                    <a href="#home" class="btn" onclick="openLoginForm()">BOOK NOW</a>
                </div>
            </section>

    
            <section class="section about" id="about" aria-label="about">
                <figure class="about-bus img-holder" style="--width: 400; --height: 720;">
                    <img src="./assets/images/about-bus.jpg" width="400" height="720" loading="lazy" alt="" class="img-cover">
                </figure>
                    <div class="container">
                      <p class="section about subtitle">Why Choose Us</p>
                  
                      <h2 class="h2 sectionabout-title">We Are Professional Bus Agency</h2>
                  
                      <p class="sectionabout-text">
                        Sed ut perspiciatis unde omnis iste natus error volup tatem accusantium dolorem que laudantium,
                        totam inventore.
                      </p>
                  
                      <ul class="about-list">
                  
                        <li class="about-item">
                          <div class="about-icon">
                            <ion-icon name="chevron-forward"></ion-icon>
                          </div>
                          <p class="about-text">
                            Offer a fleet of modern, well-maintained buses equipped with the latest amenities for comfort and safety.
                          </p>
                        </li>

                            <li class="about-item">
                                <div class="about-icon">
                                    <ion-icon name="chevron-forward"></ion-icon>
                                </div>

                               <p class="about-text">
                                Employ experienced, trained, and professional drivers who prioritize safety and ensure a smooth and enjoyable journey for passengers.
                               </p> 
                            </li>

                            <li class="about-item">
                                <div class="about-icon">
                                    <ion-icon name="chevron-forward"></ion-icon>
                                </div>

                               <p class="about-text">
                                Offer customizable charter packages to accommodate a variety of events and purposes, including corporate outings, school trips, weddings, and more.
                               </p> 
                            </li>

                            <li class="about-item">
                                <div class="about-icon">
                                    <ion-icon name="chevron-forward"></ion-icon>
                                </div>

                               <p class="about-text">
                                Provide easy and flexible online booking options, allowing customers to reserve buses according to their specific needs and preferences.

                               </p> 
                            </li>

                            <li class="about-item">
                                <div class="about-icon">
                                    <ion-icon name="chevron-forward"></ion-icon>
                                </div>

                               <p class="about-text">
                                Maintain transparent pricing with no hidden fees, providing customers with clear and competitive rates for different charter services.
                               </p> 
                            </li>

                            <li class="about-item">
                                <div class="about-icon">
                                    <ion-icon name="chevron-forward"></ion-icon>
                                </div>

                               <p class="about-text">
                                Emphasize a commitment to punctuality, ensuring that buses arrive on time and adhere to schedules, contributing to a reliable and efficient service.
                               </p> 
                            </li>


                        </ul>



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
        // JavaScript functions to handle opening and closing of the login popup
        function openLoginForm() {
        console.log("Open login form");
        document.getElementById("loginPopup").style.display = "block";
        document.getElementById("overlay").style.display = "block";
        }

        function closeLoginForm() {
            document.getElementById("loginPopup").style.display = "none";
            document.getElementById("overlay").style.display = "none";
        }
    </script>
    
    <script>
      function openRegistrationForm() {
          document.getElementById("registrationPopup").style.display = "block";
          document.getElementById("registrationOverlay").style.display = "block";
      }
  
      function closeRegistrationForm() {
          document.getElementById("registrationPopup").style.display = "none";
          document.getElementById("registrationOverlay").style.display = "none";
      }
  
      function validateRegistration() {
          var newUsername = document.getElementById("newUsername").value;
          var newEmail = document.getElementById("newEmail").value;
          var newPassword = document.getElementById("newPassword").value;
          var confirmPassword = document.getElementById("confirmPassword").value;
  
          // Basic validation
          if (newUsername === "" || newEmail === "" || newPassword === "" || confirmPassword === "") {
              alert("All fields are required");
              return false;
          }
  
          // Validate email format
          var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!emailRegex.test(newEmail)) {
              alert("Invalid email format");
              return false;
          }
  
          // Validate password length
          if (newPassword.length < 6) {
              alert("Password must be at least 6 characters long");
              return false;
          }
  
          // Confirm password match
          if (newPassword !== confirmPassword) {
              alert("Passwords do not match");
              return false;
          }
  
          // Additional validation or form submission logic can be added here
  
          // If all validations pass, you can submit the form or perform additional actions
          alert("Registration successful!");
          closeRegistrationForm();
          return true;
      }
  </script>
    
</body>

</html>
