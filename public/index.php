<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Hello, world!</title>
    
    <style>
        .navbar {
            padding: 1rem 2rem;
            background-color: #fff;
            border-bottom: 1px solid #eee;
        }

        .navbar-brand {
            font-weight: 800;
            line-height: 1.1;
            text-transform: uppercase;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #444 !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            margin: 0 10px;
        }

        .contact-info {
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Center the menu on desktop */
        @media (min-width: 992px) {
            .navbar-collapse {
                display: flex !important;
                justify-content: center;
            }
        }

        :root {
            --footer-bg: #343a40; /* Dark gray background */
            --accent-color: #ffffff;
        }

        .footer-section {
            background-color: var(--footer-bg);
            color: white;
            position: relative;
            padding-bottom: 20px;
        }

        /* Custom Wave SVG Positioning */
        .footer-wave {
            position: relative;
            top: 0;
            width: 100%;
            line-height: 0;
        }

        .footer-wave svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 80px;
        }

        .footer-wave .shape-fill {
            fill: #f8f9fa; /* Matches the content background above the footer */
        }

        .footer-logo {
            max-width: 250px;
            margin-bottom: 20px;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .contact-info i {
            width: 25px;
            color: white;
        }

        .bottom-bar {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 40px;
            font-size: 14px;
        }

        .social-icons a {
            color: white;
            margin-left: 15px;
            font-size: 18px;
        }
    </style>
  </head>
  <body>
    
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand" href="#">
            Vccination<br>Booking System
        </a>

        <!-- Mobile Toggle (Right aligned on small screens) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Centered Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Vaccines</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Testimonials</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
        </div>

        <!-- Right Side: Contact & Burger Menu Icon (Hidden on mobile as it's part of the toggler) -->
        <div class="d-none d-lg-flex align-items-center">
            <div class="contact-info me-3">
                <i class="bi bi-telephone"></i>
                <span>+901234576</span>
            </div>
            <div class="ms-2">
                <i class="bi bi-list fs-3"></i>
            </div>
        </div>
    </div>
</nav>




<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
?>
<!-- footer start -->
 <footer class="footer-section">
    <!-- Wave Svg -->
    <div class="footer-wave">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>

    <div class="container mt-4">
        <div class="row">
            <!-- Brand and About -->
            <div class="col-lg-5 mb-4">
                <div class="mb-3">
                    <a class="navbar-brand " href="#" style="color: white; " >
                        Vccination<br>Booking System
                    </a>
                </div>



            <p class="small lh-base text-secondary" style="color: #b0b0b0 !important;">
                    In pursuit of higher standards in patient care, undergraduate and post graduate teaching and vocational training at all levels of ancillary staff, Jinnah Medical and Dental College has established a 120 bed hospital to house its Department of Cardiology, Cardiothoracic Surgery and other surgical services.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6 mb-4 text-center">
                <h5 class="mb-4 fw-bold">Quick Links</h5>
                <div class="footer-links">
                    <a href="#">Home</a>
                    <a href="#">About us</a>
                    <a href="#">Vaccines</a>
                    <a href="#">Contact Us</a>
                </div>
            </div>

                        <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="mb-4 fw-bold text-center">Contact Us</h5>
                <div class="contact-info ps-lg-4">
                    <p class="small mb-2 d-flex align-items-start">
                        <i class="fas fa-map-marker-alt mt-1"></i> 
                        <span>22-23, Shaheed-e-Millat Road Karachi, Pakistan</span>
                    </p>
                    <p class="small mb-2">
                        <i class="fas fa-phone"></i> UAN: 111-001-786 ; Ext: 1002 , 1040
                    </p>
                    <p class="small mb-2">
                        <i class="fab fa-whatsapp"></i> Whatsapp: +92 302 8562081
                    </p>
                    <p class="small mb-2">
                        <i class="fas fa-envelope"></i> info.medicare@jmc.edu.pk
                    </p>
                </div>
            </div>
            
<div class="col-lg-3 col-md-6 ">

    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.021789560621!2d67.07171697515213!3d24.863105377927507!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33ea3db108f41%3A0x42acc4507358b160!2sAptech%20Learning%2C%20Shahrah%20e%20Faisal%20Center!5e0!3m2!1sen!2s!4v1777660236867!5m2!1sen!2s" height="300px " style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        
</div>

            <!-- Contact Us -->

        </div>

        <!-- Bottom Copyright Bar -->
        <div class="bottom-bar">
            <div class="row align-items-center">
                <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-secondary">Copyright © Medicare Hospital 2016. All Right Reserved</p>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
</html>

<!-- footer end -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->


  </body>
</html>