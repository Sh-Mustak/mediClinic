<?php
include_once('hms/include/config.php');
if (isset($_POST['submit'])) {
    $name = $_POST['fullname'];
    $email = $_POST['emailid'];
    $mobileno = $_POST['mobileno'];
    $dscrption = $_POST['description'];
    $query = mysqli_query($con, "insert into tblcontactus(fullname,email,contactno,message) value('$name','$email','$mobileno','$dscrption')");
    echo "<script>alert('Your information succesfully submitted');</script>";
    echo "<script>window.location.href ='index.php'</script>";
} ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> MediClinic</title>

    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Font Awesome 6.7.2 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    

    <link rel="stylesheet" href="assets/css/fontawsom-all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <!-- <link rel="stylesheet" type="text/css" href="assets/css/style.css" /> -->
    <link rel="stylesheet" type="text/css" href="assets/css/style2.css" />
    <!-- Font Awesome CDN -->



    <style>
        /* Updated Colors */
$primary-color: #1f78b4;
$secondary-color: #f0f5fa;
$button-hover-color: #1d6ca1;
$background-color: #f0f5fa;

/* Button Colors */
.btn-success {
    background-color: $primary-color;
    border-color: $primary-color;
    &:hover, &:active, &:focus {
        background-color: $button-hover-color !important;
        border-color: $button-hover-color !important;
        box-shadow: none !important;
    }
}

/* Body and Background */
body {
    background-color: $background-color !important;
}

/* Header Colors */
header .header-nav {
    background-color: #f5f8fa; /* Softer light gray */
}

.small-menu {
    color: $primary-color;
}

/* Our Blog Section */
.our-blog {
    background-color: $secondary-color;
}

.blog-single-det {
    background-color: #fff; /* Maintain clean white for better readability */
}

/* Contact Us Colors */
.contact-rooo {
    background-color: #fff;
}

/* Gallery */
.gallery-title {
    color: $primary-color;
}

/* Filter Buttons */
.filter-button {
    border: 1px solid $primary-color;
    color: $primary-color;
    &:hover {
        background-color: $primary-color;
        color: #fff;
    }
}

/* Footer Colors
.footer {
    background-color: #444;
} */

/* .copy {
    background-color: #333; /* Darker footer for contrast */


/* Form Control Focus */
.form-control:focus {
    box-shadow: none !important;
    border: 2px solid $primary-color;
}


    </style>
</head>

<body>

    <!-- ################# Header Starts Here#######################--->

    <header id="menu-jk" style="background-color: #f8fbfd; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <div id="nav-head" class="header-nav py-3">
        <div class="container">
            <div class="row align-items-center">
                <!-- Brand -->
                <a href="/mediclinic" class="col-lg-2 col-md-3 col-sm-12 logo" style="font-weight:bold; font-size:36px; ">
                    <span style="color:#2E86DE;">Medi</span><span style="color:#00C897;">Clinic</span>
                    <a data-toggle="collapse" data-target="#menu" href="#menu">
                        <i class="fas d-block d-md-none small-menu fa-bars"></i>
                    </a>
                </a>

                <!-- Nav Items -->
                <div id="menu" class="col-lg-6 col-md-9 d-none d-md-block nav-item">
                    <ul style="display: flex; justify-content: center; gap: 10px; margin: 0; padding: 0; list-style: none;">
                        <li><a href="#" style="color: #333; font-weight: 500; text-decoration: none;">Home</a></li>
                        <li><a href="#services" style="color: #333; font-weight: 500; text-decoration: none;">Our Services</a></li>
                        <!-- <li><a href="#about_us" style="color: #333; font-weight: 500; text-decoration: none;">About Us</a></li> -->
                        
                        <li><a href="#contact_us" style="color: #333; font-weight: 500; text-decoration: none;">Contact Us</a></li>
                        <li><a href="login.html" style="color: #333; font-weight: 500; text-decoration: none;">SignUp</a></li>
                        <li><a href="blog.php" style="color: #333; font-weight: 500; text-decoration: none;">Blog</a></li>
                    </ul>
                </div>

                <!-- Appointment Button -->
                <div style=" padding-right: 10px; " class="col-sm-2 d-none d-lg-block text-end">
                    <a class="btn" href="hms/user-login.php" style="background-color: #2E86DE; color: #fff; font-weight: 500; padding: 8px 10px; border-radius: 30px; box-shadow: 0 4px 12px rgba(46,134,222,0.3); transition: 0.3s;">
                        Book an Appointment
                    </a>
                </div>
                <div class="col-sm-2 d-none d-lg-block text-end">
                    <a class="btn" href="http://localhost/mediclinic/blood/" style="background-color:rgb(222, 58, 46); color: #fff; font-weight: 500; padding: 8px 10px; border-radius: 30px; box-shadow: 0 4px 12px rgba(46,134,222,0.3); transition: 0.3s;">
                        Blood Bank
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>



    <!-- ################# Slider Starts Here#######################--->

    <div class="slider-detail">

        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100" src="assets/images/slider/slider-1.jpeg" alt="Second slide">
                    <div class="carousel-cover"></div>
                    <div class="carousel-caption vdg-cur d-none d-md-block">
                        <h5 class="animated bounceInDown">Welcome to MediClinic Caring for You Always</h5>
                    </div>
                </div>

                <div class="carousel-item ">
                    <img class="d-block w-100" src="assets/images/slider/slider-2.jpeg" alt="Third slide">
                    <div class="carousel-cover"></div>
                    <div class="carousel-caption vdg-cur d-none d-md-block">
                        <h5 class="animated bounceInDown">Personalized Care from Expert Medical Staff</h5>
                    </div>

                </div>
                <div class="carousel-item ">
                    <img class="d-block w-100" src="assets/images/slider/slider-3.jpeg" alt="Third slide">
                    <div class="carousel-cover"></div>
                    <div class="carousel-caption vdg-cur d-none d-md-block">
                        <h5 class="animated bounceInDown">Your Health, Our Priority – MediClinic</h5>
                    </div>

                </div>
                <div class="carousel-item ">
                    <img class="d-block w-100" src="assets/images/slider/slider-4.jpeg" alt="Third slide">
                    <div class="carousel-cover"></div>
                    <div class="carousel-caption vdg-cur d-none d-md-block">
                        <h5 class="animated bounceInDown">Modern Facilities with Compassionate Care</h5>
                    </div>

                </div>

            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>


    </div>







    <!-- ################# Our Departments Starts Here#######################--->


    <section id="services" class="key-features department">
        <div class="container">
            <div class="inner-title">

                <h2>Our Services</h2>
                <p>Take a look at some of the essential healthcare services we offer at MediClinic</p>
            </div>

            <div class="row ">
                <div class="col-lg-4 col-md-6 service-box">
                    <div class="single-key">
                    <i class="fa-solid fa-user-nurse"></i>
                        <h5>General Physician</h5>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 service-box">
                    <div class="single-key">
                    <i class="fas fa-head-side-mask"></i>
                        <h5>ENT</h5>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 service-box">
                    <div class="single-key">
                    <i class="fas fa-microscope"></i>
                        <h5>Lab Test</h5>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 service-box">
                    <div class="single-key">
                    <i class="fas fa-tooth"></i>
                        <h5>Dentist</h5>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 service-box">
                    <div class="single-key">
                    <i class="fas fa-syringe"></i>
                        <h5>Vaccines </h5>
                    </div>
                </div>



                <div class="col-lg-4 col-md-6">
                    <div class="single-key">
                    <i class="fas fa-cut"></i>
                        <h5> Minor Surgery</h5>

                    </div>
                </div>
            </div>






        </div>

    </section>




    <!--  ************************* About Us Starts Here ************************** -->

    <section id="about_us" class="about-us">
        <div class="row no-margin">
            <div class="col-sm-6 image-bg no-padding">
               <img src="assets/images/gallery/about_1.jpeg" class="img-responsive" alt="">
            </div>
            <div class="col-sm-6 abut-yoiu">
                <h3>About Our MediClinic</h3>
                <?php
                $ret = mysqli_query($con, "select * from tblpage where PageType='aboutus' ");
                while ($row = mysqli_fetch_array($ret)) {
                ?>

                    <p><?php echo $row['PageDescription']; ?>.</p><?php } ?>
            </div>
        </div>
    </section>


    <!--  ************************* Gallery Starts Here ************************** -->
    <!-- <div id="gallery" class="gallery">
        <div class="container">
            <div class="inner-title">

                <h2>Our Gallery</h2>
                <p>View Our Gallery</p>
            </div>
            <div class="row">


                <div class="gallery-filter d-none d-sm-block ">
                    <button class="btn btn-default filter-button" data-filter="all">All</button>
                    <button class="btn btn-default filter-button" data-filter="hdpe">Dental</button>
                    <button class="btn btn-default filter-button" data-filter="sprinkle">Cardiology</button>
                    <button class="btn btn-default filter-button" data-filter="spray"> Neurology</button>
                    <button class="btn btn-default filter-button" data-filter="irrigation">Laboratry</button>
                </div>
                <br />



                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
                    <img src="assets/images/gallery/gallery_01.jpg" class="img-responsive">
                </div>

                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter sprinkle">
                    <img src="assets/images/gallery/gallery_02.jpg" class="img-responsive">
                </div>

                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
                    <img src="assets/images/gallery/gallery_03.jpg" class="img-responsive">
                </div>

                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter irrigation">
                    <img src="assets/images/gallery/gallery_04.jpg" class="img-responsive">
                </div>

                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
                    <img src="assets/images/gallery/gallery_05.jpg" class="img-responsive">
                </div>



                <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
                    <img src="assets/images/gallery/gallery_06.jpg" class="img-responsive">
                </div>

            </div>
        </div>


    </div> -->
    <!-- ######## Gallery End ####### -->


    <!--  ************************* Contact Us Starts Here ************************** -->

    <section id="contact_us" class="contact-us-single">
    <div class="row no-margin">
        <div class="col-sm-12 cop-ck">
            <form method="post">
                <h2>Contact Form</h2>

                <!-- Name Field -->
                <div class="row cf-ro">
                    <div class="col-sm-3"><label>Enter Name:</label></div>
                    <div class="col-sm-8">
                        <input type="text" 
                               name="fullname" 
                               class="form-control input-sm" 
                               placeholder="Enter your full name (e.g. John Doe)" 
                               required 
                               pattern="^[A-Za-z\s]{3,}$"
                               title="Name should be at least 3 characters and contain only letters and spaces.">
                    </div>
                </div>

                <!-- Email Field -->
                <div class="row cf-ro">
                    <div class="col-sm-3"><label>Email Address:</label></div>
                    <div class="col-sm-8">
                    <input type="email" 
                        name="emailid" 
                        class="form-control input-sm" 
                        placeholder="Enter your Gmail address (e.g. example@gmail.com)" 
                        required 
                        pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$" 
                        title="Email must be a valid Gmail address ending with @gmail.com">

                    </div>
                </div>

                <!-- Mobile Number Field -->
                <div class="row cf-ro">
                    <div class="col-sm-3"><label>Mobile Number:</label></div>
                    <div class="col-sm-8">
                        <input type="text" 
                               name="mobileno" 
                               class="form-control input-sm" 
                               placeholder="Enter 11-digit number starting with 01" 
                               required 
                               pattern="^01[0-9]{9}$" 
                               title="Mobile number must be 11 digits and start with 01.">
                    </div>
                </div>

                <!-- Message Field -->
                <div class="row cf-ro">
                    <div class="col-sm-3"><label>Enter Message:</label></div>
                    <div class="col-sm-8">
                        <textarea rows="5" 
                                  name="description" 
                                  class="form-control input-sm" 
                                  placeholder="Type your message here (minimum 10 characters)" 
                                  required 
                                  minlength="10"
                                  title="Message should be at least 10 characters."></textarea>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row cf-ro">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-8">
                        <button class="btn btn-success btn-sm" type="submit" name="submit">Send Message</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</section>






    <!-- ################# Footer Starts Here#######################--->


    <footer class="hms-footer">
    <div class="hms-container">
        <div class="hms-row">
            <!-- Contact Us Section -->
            <!-- <div class="hms-col-contact">
                <h2>Contact Us</h2>
                <address class="hms-md-margin-bottom-40">
                    <?php
                    $ret = mysqli_query($con, "select * from tblpage where PageType='contactus' ");
                    while ($row = mysqli_fetch_array($ret)) {
                    ?>
                        <?php echo $row['PageDescription']; ?> <br>
                        Phone: <?php echo $row['MobileNumber']; ?> <br>
                        Email: <a href="mailto:<?php echo $row['Email']; ?>"><?php echo $row['Email']; ?></a><br>
                        Timing: <?php echo $row['OpenningTime']; ?>
                    </address>
                <?php } ?>
            </div> -->

            <!-- Quick Links Section -->
            <div class="hms-col-links">
                <h3>Quick Links</h3>
                <ul class="hms-footer-links">
                    <li><a href="#">Home</a></li>
                    <!-- <li><a href="#">Services</a></li>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Gallery</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Patient Portal</a></li> -->
                </ul>
            </div>

            <!-- Emergency Contact Section -->
            <div class="hms-col-emergency">
                <h3>Emergency Contacts</h3>
                <ul class="hms-footer-links">
                    <li>Ambulance: <a href="tel:+123456789">+8801616108956 </a></li>
                    <li>General Inquiries: <a href="tel:+987654321">+8801616108956 </a></li>
                    <li>Medical Assistance: <a href="tel:+111223344">tanbir.bac@gmail.com  </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Footer Bottom Section -->
    <div class="hms-copy">
        <div class="hms-container">
            &#169; 2025 MediClinic. All Rights Reserved.
        </div>
    </div>
</footer>



</body>

<script src="assets/js/jquery-3.2.1.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/plugins/scroll-nav/js/jquery.easing.min.js"></script>
<script src="assets/plugins/scroll-nav/js/scrolling-nav.js"></script>
<script src="assets/plugins/scroll-fixed/jquery-scrolltofixed-min.js"></script>

<script src="assets/js/script.js"></script>



</html>