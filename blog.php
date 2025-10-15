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
                    <a class="btn" href="https://blood.pkmcbd.com/" style="background-color:rgb(222, 58, 46); color: #fff; font-weight: 500; padding: 8px 10px; border-radius: 30px; box-shadow: 0 4px 12px rgba(46,134,222,0.3); transition: 0.3s;">
                        Blood Bank
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
</section>


  <style>
    .blog-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 10px;
      transition: box-shadow 0.3s;
      height: 100%;
    }
    .blog-card:hover {
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .blog-image {
      height: 180px;
      object-fit: cover;
      border-top-left-radius: 8px;
      border-top-right-radius: 8px;
      width: 100%;
    }
    .blog-content {
      padding: 15px;
    }
    .doctor-name {
      font-size: 0.9rem;
      color: #666;
    }
  </style>

<div class="container mt-4">
    <h2 class="text-center mb-4">Our Blogs</h2>
    <div class="row gy-4">
        <?php
        $blogs = mysqli_query($con, "SELECT blogs.*, doctors.doctorName FROM blogs LEFT JOIN doctors ON blogs.doctor_id = doctors.id ORDER BY blogs.id DESC");
        while ($blog = mysqli_fetch_assoc($blogs)) {
        ?>
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="blog-card h-100">
                <?php if ($blog['image']) { ?>
                    <img src="hms/admin/assets/images/<?php echo $blog['image']; ?>" class="blog-image" alt="Blog Image">
                <?php } else { ?>
                    <img src="https://via.placeholder.com/400x180?text=No+Image" class="blog-image" alt="No Image">
                <?php } ?>
                <div class="blog-content">
                    <h5><?php echo htmlentities($blog['title']); ?></h5>
                    <p class="doctor-name"><i class="fa fa-user-md"></i> <?php echo htmlentities($blog['doctorName']); ?></p>
                    <p><?php echo substr(strip_tags($blog['description']), 0, 100); ?>...</p>
                    <a href="blog-details.php?id=<?php echo $blog['id']; ?>" class="btn btn-primary btn-sm mt-2">Read More</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>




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