


<?php error_reporting(0);
session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediclinic Blood Donation Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css">
    <style>
        .top-bar {
            background-color: rgb(255, 255, 255);
            padding: 5px 0;
        }
        .top-bar a {
            text-decoration: none;
            color: #333;
        }
        .top-bar .social-icons a {
            margin-right: 15px;
            color: black;
        }
        .top-bar i {
            margin-right: 5px;
            color: black;
        }
        @media (max-width: 580px) {
            .top-bar .address {
                display: none; /* মোবাইলে এড্রেস লুকানো */
            }
        }
        .navbar .nav-item {
            margin: 0 5px; /* নেভিগেশন আইটেমগুলোর উপরে-নিচে এবং পাশের মার্জিন সমান */
        }
        .navbar .nav-link {
            padding: 10px 15px;
        }
        .dropdown-menu {
            min-width: 150px;
        }
    </style>
</head>
<body>


<!-- Navbar Section -->
<nav class="navbar navbar-expand-lg navbar-dark bg-red">
    <div class="container">
        <a class="navbar-brand text-light text-uppercase fw-bolder" href="/mediclinic/blood">Mediclinic Blood</a>
        <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav " aria-expanded="false" aria-label="Toggle navigation text-light">
            <span class="navbar-toggler-icon text-light"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav fw-bold ms-auto text-uppercase">
                <li class="nav-item">
                    <a class="nav-link active " href="/mediclinic">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="donor-list.php">Donor List</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="#">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="contact.php">Contact</a>
                </li>

                <?php if (!isset($_SESSION['login'])) { ?>
                    <li class="nav-item p-1">
                        <a style="background-color:white; color: black; margin-top:0px;" class="btn btn-warning" href="login.php">Login</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item dropdown">
                        <a style="background-color:white; color: black; margin-top:4px;" class="btn btn-primary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Profile
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a style="background-color:white;" class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a style="background-color:white;" class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php } ?> <br>
                <li class="nav-item p-1">
                        <a style="background-color:white;" class="btn btn-primary text-dark  " href="sign-up.php">
                            Become Donar
                        </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

