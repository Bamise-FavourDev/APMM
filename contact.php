<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
if (isset($_POST['submit'])) {

    // Collect form data
    $name     = htmlspecialchars($_POST['name']);
    $email    = htmlspecialchars($_POST['email']);
    $phone    = htmlspecialchars($_POST['phone']);
    $category = htmlspecialchars($_POST['category']);
    $subject  = htmlspecialchars($_POST['subject']);
    $message  = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {

        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'favourbamise128@gmail.com';
        $mail->Password   = 'wtep jnmn hcru twrv';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // SENDER
        $mail->setFrom($email, $name);

        // RECEIVER
        $mail->addAddress('favourbamise858@gmail.com');

        // REPLY TO USER
        $mail->addReplyTo($email, $name);

        // CONTENT
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form: " . $subject;

        $mail->Body = "
            <h3>New Message from Contact Form</h3>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Category:</strong> {$category}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong><br>{$message}</p>
        ";

        $mail->AltBody = "Name: $name\nEmail: $email\nPhone: $phone\nCategory: $category\nSubject: $subject\nMessage: $message";

        $mail->send();

        $_SESSION['success'] = true;
        header("Location: contact.php");
        exit;
    } catch (Exception $e) {

        $_SESSION['error'] = $mail->ErrorInfo;
        header("Location: contact.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Contact Altar of Prayer and Miracle Ministry, connect with Prophet Segun Adeniran, APMM, and Wakationaabayo, and reach the ministry through the contact form and map.">
    <meta name="keywords"
        content="APMM contact, Prophet Segun Adeniran, Wakationaabayo, church contact, prayer ministry contact">
    <meta name="author" content="Awaiken">
    <!-- Page Title -->
    <title>APMM (ALTAR OF PRAYER AND MIRACLE MINISTRY) Contact Us</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/faviconn.png">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <!-- Font Awesome Icon Css-->
    <link href="css/all.css" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="css/mousecursor.css">
    <!-- Audio Css File -->
    <link rel="stylesheet" href="css/plyr.css">
    <!-- Main Custom Css -->
    <link href="css/custom.css" rel="stylesheet" media="screen">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="images/fav.png" alt="APMM icon"></div>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- Header Start -->
    <header class="main-header" id="header">
        <div class="header-sticky">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <!-- Logo Start -->
                    <a class="navbar-brand brand-logo" href="index.html">
                        <img src="images/apmm.png" alt="APMM Logo">
                    </a>
                    <!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
                                <li class="nav-item"><a class="nav-link" href="ministries.html">Ministries</a></li>
                                <li class="nav-item submenu">
                                    <a class="nav-link" href="sermons.html">Media</a>
                                    <ul>
                                        <li><a class="nav-link" href="sermons.html">Sermons</a></li>
                                        <li><a class="nav-link" href="downloads.html">Downloads</a></li>
                                        <li><a class="nav-link" href="membership.html">Membership</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="index.html#upcoming">Upcoming
                                        Programs</a></li>
                                <li class="nav-item"><a class="nav-link" href="index.html#giving">Giving</a></li>
                                <li class="nav-item"><a class="nav-link" href="gallery.html">Gallery</a></li>
                                <li class="nav-item"><a class="nav-link" href="center.html">Centres</a></li>
                                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- Main Menu End -->

                    <div class="navbar-toggle"></div>
                </div>
            </nav>
            <div class="responsive-menu"></div>
        </div>
    </header>
    <!-- Header End -->

    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Contact Us</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Contact Intro Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="contact-information">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Get in touch</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Reach APMM, connect with <span>Prophet Segun Adeniran</span>, and follow our online
                                ministry family
                            </h2>
                            <p class="wow fadeInUp contact-intro-copy" data-wow-delay="0.2s">
                                Use the form on this page for enquiries, prayer requests, testimonies, invitations, or
                                general ministry communication. The social media columns below also include placeholder
                                links for Prophet Segun Adeniran, APMM, and Wakationaabayo.
                            </p>
                        </div>

                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.25s">
                            <div class="icon-box">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="contact-info-content">
                                <p>Phone</p>
                                <h3><a href="tel:+2348068257891">+234 806 825 7891</a></h3>
                            </div>
                        </div>

                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="contact-info-content">
                                <p>Email</p>
                                <h3><a
                                        href="mailto:altarofprayerandmiracleministry@gmail.com">altarofprayerandmiracleministry@gmail.com</a>
                                </h3>
                            </div>
                        </div>

                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.55s">
                            <div class="icon-box">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="contact-info-content">
                                <p>Location</p>
                                <h3>Beside Jofans Furniture, Ijagbo-Offa, Kwara State, Nigeria</h3>
                            </div>
                        </div>

                        <!-- <div class="contact-note wow fadeInUp" data-wow-delay="0.7s">
                            <p>
                                This page is ready for your final links. Replace any social URL, WhatsApp number, map
                                embed, or form action with your preferred details whenever you are ready.
                            </p>
                        </div> -->
                    </div>
                </div>
                <!-- contact form start -->
                <div class="col-lg-6" id="contact-form">
                    <div class="contact-us-form wow fadeInUp" data-wow-delay="0.25s">
                        <form action="contact.php" method="POST" data-toggle="validator"
                            class="wow fadeInUp" data-wow-delay="0.5s">
                            <div class="row">
                                <div class="form-group col-md-6 mb-4">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Full Name"
                                        required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Email Address" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone" class="form-control" placeholder="Phone Number"
                                        required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>Contact Category</label>
                                    <select class="form-control" name="category" required>
                                        <option value="">Select a category</option>
                                        <option value="Prayer Request">Prayer Request</option>
                                        <option value="Testimony">Testimony</option>
                                        <option value="General Enquiry">General Enquiry</option>
                                        <option value="Invitation">Invitation</option>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-12 mb-4">
                                    <label>Subject</label>
                                    <input type="text" name="subject" class="form-control"
                                        placeholder="Subject of your message" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-12 mb-4">
                                    <label>Message</label>
                                    <textarea name="message" class="form-control" rows="6"
                                        placeholder="Write your message here" required></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="col-12">
                                    <div class="contact-form-btn">
                                        <button name="submit" type="submit" class="btn-default">Send Message</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- contact form end -->
            </div>
        </div>
    </div>
    <!-- Contact Intro End -->

    <!-- Social Handles Start -->
    <div class="our-services contact-social-hub">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h3 class="wow fadeInUp">social handles</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Official contact columns for
                            <span>Prophet Segun Adeniran</span>, <span>APMM</span>, and
                            <span>Wakationaabayo</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="service-item contact-social-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="icon-box">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="service-body">
                            <div class="service-content">
                                <h3>Prophet Segun Adeniran</h3>
                            </div>
                            <p>Reach Out to prophet segun Adeniran</p>
                        </div>
                        <!-- Each social handle is kept on a single clean row for easier editing later -->
                        <ul class="contact-social-list">
                            <li>
                                <a href="https://www.facebook.com/segun.adeniran" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-facebook-f"></i>
                                        Facebook
                                    </span>
                                    <span class="contact-social-tag">Segun Adeniran</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://wa.me/2348068257891" target="_blank" rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-whatsapp"></i>
                                        WhatsApp
                                    </span>
                                    <span class="contact-social-tag">234 806 8257 891</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@prophet Segun Adeniran?" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-tiktok"></i>
                                        TikTok
                                    </span>
                                    <span class="contact-social-tag">prophet Segun Adeniran</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/@prophet Segun Adeniranran-b8o" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-youtube"></i>
                                        YouTube
                                    </span>
                                    <span class="contact-social-tag">Prophet Segun Adeniran</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-item contact-social-card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="icon-box">
                            <i class="fa-solid fa-church"></i>
                        </div>
                        <div class="service-body">
                            <div class="service-content">
                                <h3>APMM</h3>
                            </div>
                            <p>Get in contact with the Prayer Altar today</p>
                        </div>
                        <ul class="contact-social-list">
                            <li>
                                <a href="https://www.facebook.com/share/g/18RL9oEcCw/" target="_blank" rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-facebook-f"></i>
                                        Facebook
                                    </span>
                                    <span class="contact-social-tag">ALTAR OF PRAYER AND MIRACLE MINISTRY OFFA</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://wa.me/2348068257891" target="_blank" rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-whatsapp"></i>
                                        WhatsApp
                                    </span>
                                    <span class="contact-social-tag">234 806 8257 891</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@prophet Segun Adeniran?" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-tiktok"></i>
                                        TikTok
                                    </span>
                                    <span class="contact-social-tag">prophet Segun Adeniran</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/@prophet Segun Adeniranran-b8o" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-youtube"></i>
                                        YouTube
                                    </span>
                                    <span class="contact-social-tag">Prophet Segun Adeniran</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-item contact-social-card wow fadeInUp" data-wow-delay="0.6s">
                        <div class="icon-box">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>
                        <div class="service-body">
                            <div class="service-content">
                                <h3>WAKATI ONA ABAYO TV || SOLUTION HOUR</h3>
                            </div>
                            <p>Program, flyers, livestreams, and outreach.</p>
                        </div>
                        <ul class="contact-social-list">
                            <li>
                                <a href="https://www.facebook.com/share/g/1SYzTyGXgP/" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-facebook-f"></i>
                                        Facebook
                                    </span>
                                    <span class="contact-social-tag">WAKATI ONA ABAYO TV</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://wa.me/2348068257891" target="_blank" rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-whatsapp"></i>
                                        WhatsApp
                                    </span>
                                    <span class="contact-social-tag">234 806 8257 891</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@prophet Segun Adeniran?" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-tiktok"></i>
                                        TikTok
                                    </span>
                                    <span class="contact-social-tag">prophet Segun Adeniran</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/@WAKATIONAABAYOTVSOLUTIONHOUR" target="_blank"
                                    rel="noopener noreferrer">
                                    <span class="contact-social-name">
                                        <i class="fa-brands fa-youtube"></i>
                                        YouTube
                                    </span>
                                    <span class="contact-social-tag">WAKATI ONA ABAYO TV || SOLUTION HOUR</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Social Handles End -->

    <!-- Map Section Start -->
    <div class="contact-map-section">
        <div class="container">
            <div class="row section-row contact-map-heading">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h3 class="wow fadeInUp">find us</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Visit the ministry location on the map</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="google-map">
            <div class="container-fluid">
                <div class="google-map-iframe">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31595.595377319838!2d4.702733591470585!3d8.157392911705472!2m3!1f0!2f0!3f0
                        !3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1037c1d6fa89483b%3A0xd7a096adb8710446!2sAltar%20Of%20And%20Miracle%20Ministry%2C%20Ijagbo!5e0!3m2!1se
                        n!2sng!4v1777308158492!5m2!1sen!2sng" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Map Section End -->

    <!-- Footer Start -->
    <footer class="main-footer" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- About Footer Start -->
                    <div class="about-footer">
                        <!-- Footer Logo Start -->
                        <div class="footer-logo footer-brand">
                            <img src="images/top_logo.png" alt="APMM footer logo">
                        </div> <br> <br>
                        <!-- Footer Logo End -->

                        <!-- About Footer Content Start -->
                        <div class="about-footer-content">
                            <p>Altar of Prayer And Miracle Ministry is a ministry of prayer where the move of God is
                                always experienced</p>
                        </div> <br> <br>
                        <!-- Footer Social Links Start -->
                        <div class="footer-social-links">
                            <ul style="list-style: none; padding: 0; display: flex; gap: 15px; align-items: center;">
                                <!-- Facebook -->
                                <li>
                                    <a href="https://www.facebook.com/segun.adeniran/" target="_blank"
                                        rel="noopener noreferrer"
                                        style="color:#190c5e; font-size: 18px;">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                </li>

                                <!-- WhatsApp -->
                                <li>
                                    <a href="https://wa.me/2348068257891" target="_blank"
                                        rel="noopener noreferrer"
                                        style="color:#190c5e; font-size: 18px;">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                </li>

                                <!-- tiktok -->
                                <li>
                                    <a href="https://www.tiktok.com/prophetsegunadeni" target="_blank"
                                        rel="noopener noreferrer"
                                        style="color:#190c5e; font-size: 18px;">
                                        <i class="fa-brands fa-tiktok"></i>
                                    </a>
                                </li>

                                <!-- YouTube -->
                                <li>
                                    <a href="https://www.youtube.com/@ProphetSegunAdeniran-b8o" target="_blank"
                                        rel="noopener noreferrer"
                                        style="color:#190c5e; font-size: 18px;">
                                        <i class="fa-brands fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- Footer Social Links End -->

                    </div>
                    <!-- About Footer End -->
                </div>
                <div class="col-lg-6">
                    <!-- About Links Start -->
                    <div class="footer-contact">
                        <h3>contact</h3>
                        <!-- Footer Contact Details Start -->
                        <div class="footer-contact-details">
                            <!-- Footer Info Box Start -->
                            <div class="footer-info-box">
                                <div class="icon-box">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="footer-info-box-content">
                                    <p>+234 806 825 7891</p>
                                </div>
                            </div>
                            <!-- Footer Info Box End -->

                            <!-- Footer Info Box Start -->
                            <div class="footer-info-box">
                                <div class="icon-box">
                                    <i class="fa-solid fa-message"></i>
                                </div>
                                <div class="footer-info-box-content">
                                    <p>altarofprayerandmiracleministry@gmail.com</p>
                                </div>
                            </div>
                            <!-- Footer Info Box End -->

                            <!-- Footer Info Box Start -->
                            <div class="footer-info-box">
                                <div class="icon-box">
                                    <i class="fa-solid fa-location"></i>
                                </div>
                                <div class="footer-info-box-content">
                                    <p>Beside Jofans Furniture Ijagbo-Offa kwara State, Nigeria. </p><br>
                                </div>
                                <a href="mailto:altarofprayerandmiracleministry@gmail.com?subject=Mail from the Website"
                                    class="btn-default">Send Us A Mail</a>
                            </div>
                            <!-- Footer Info Box End -->
                        </div>
                        <!-- Footer Contact Details End -->
                    </div>
                    <!-- About Links End -->
                </div>
            </div>

            <!-- Footer Copyright Section Start -->
            <div class="footer-copyright">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6">
                        <!-- Footer Copyright Start -->
                        <div class="footer-copyright-text">
                            <p>Copyright 2026 APMM (ALTAR OF PRAYER AND MIRACLE MINISTRY). All Rights Reserved.</p>
                        </div>
                        <!-- Footer Copyright End -->
                    </div>
                </div>
            </div>
            <!-- Footer Copyright Section End -->
        </div>
    </footer>
    <!-- Footer End -->
    <?php if (isset($_SESSION['success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Message sent successfully!',
                confirmButtonColor: '#28a745'
            });
        </script>
    <?php unset($_SESSION['success']);
    endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Failed!',
                text: '<?php echo $_SESSION['error']; ?>'
            });
        </script>
    <?php unset($_SESSION['error']);
    endif; ?>
    <!-- Jquery Library File -->
    <script src="js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <!-- Magnific js file -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="js/SmoothScroll.js"></script>
    <!-- Parallax js -->
    <script src="js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="js/gsap.min.js"></script>
    <script src="js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="js/SplitText.js"></script>
    <script src="js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Audio js File -->
    <script src="js/plyr.js"></script>
    <!-- Wow js file -->
    <script src="js/wow.js"></script>
    <!-- Main Custom js file -->
    <script src="js/function.js"></script>
    <script src="assets/js/theme-panel.html"></script>
</body>

</html>