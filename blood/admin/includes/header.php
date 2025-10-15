<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <style>
        /* Fixing the navbar at the top */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar .container {
            max-width: 100%;
        }

        /* Adding padding to the body content to avoid overlap */
        body {
            padding-top: 0px; /* Adjust this based on your navbar height */
        }

        /* Mobile specific styles */
        @media (max-width: 768px) {
            .navbar-toggler {
                display: block;
                background-color: #007bff; /* Optional: change the background color of the hamburger */
            }
            .navbar-toggler-icon {
                background-color: white; /* Optional: change the hamburger icon color */
            }
        }
    </style>
</head>
<body>

<div class="brand clearfix">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <!-- লোগো বামদিকে রাখা -->
            <a class="navbar-brand" href="dashboard.php" style="font-size: 20px; color:#fff">
                PKH
            </a>

            <!-- মোবাইল ভার্সনের জন্য টগল বাটন -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- মেনু আইটেম ডানদিকে রাখা -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="img/ts-avatar.jpg" class="rounded-circle" alt="" width="30"> Account
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="accountDropdown">
                            <a class="dropdown-item" href="profile.php">Profile</a>
                            <a class="dropdown-item" href="change-password.php">Change Password</a>
                            <a class="dropdown-item" href="logout.php">Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<!-- রেসপন্সিভ ডিজাইন স্ক্রিপ্ট -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
