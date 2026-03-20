<?php
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = isset($pageTitle) ? $pageTitle . " | " . SITE_NAME : SITE_NAME . " | " . SITE_TAGLINE;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : "Let's Talk Foundation - Professional counselling, mental health advocacy and career guidance services in Kampala, Uganda."; ?>">
    <meta name="keywords" content="counselling, mental health, career guidance, Uganda, Kampala, HIV counselling, marriage counselling, peer counselling">
    <meta name="author" content="<?php echo SITE_AUTHOR; ?>">
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="<?php echo isset($pageDescription) ? $pageDescription : SITE_TAGLINE; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <title><?php echo $pageTitle; ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="/assets/css/style.css">

    <!-- Favicon (Font Awesome CSS icon) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='15' fill='%231B6CA8'/><text y='.9em' x='50%' text-anchor='middle' font-size='65' font-family='Arial'>💬</text></svg>">
</head>
<body>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <div class="topbar-left">
                <span><i class="fas fa-map-marker-alt"></i> Plot 7 Kulubya Cl, Bugolobi, Kampala</span>
                <span><i class="fas fa-clock"></i> Mon–Sat: 8:00 AM – 6:00 PM</span>
            </div>
            <div class="topbar-right">
                <a href="tel:<?php echo formatTel(SITE_PHONE1); ?>"><i class="fas fa-phone-alt"></i> <?php echo SITE_PHONE1; ?></a>
                <a href="mailto:<?php echo SITE_EMAIL_INFO; ?>"><i class="fas fa-envelope"></i> <?php echo SITE_EMAIL_INFO; ?></a>
                <div class="topbar-social">
                    <a href="<?php echo SOCIAL_FACEBOOK; ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo SOCIAL_TWITTER; ?>" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="<?php echo SOCIAL_INSTAGRAM; ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo SOCIAL_LINKEDIN; ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <header class="main-header" id="mainHeader">
        <div class="container">
            <nav class="navbar">
                <!-- Logo -->
                <a href="/index.php" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="logo-text">
                        <span class="logo-name">Let's <strong>Talk</strong></span>
                        <span class="logo-sub">Foundation</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <ul class="nav-links" id="navLinks">
                    <li><a href="/index.php" class="<?php echo isActivePage('index'); ?>"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="/about.php" class="<?php echo isActivePage('about'); ?>">About Us</a></li>
                    <li class="dropdown">
                        <a href="/services.php" class="<?php echo isActivePage('services'); ?> dropbtn">Services <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-menu">
                            <div class="dropdown-grid">
                                <div class="dropdown-col">
                                    <h4><i class="fas fa-brain"></i> Counselling</h4>
                                    <a href="/services.php#mental"><i class="fas fa-head-side-brain"></i> Mental Counselling</a>
                                    <a href="/services.php#hiv"><i class="fas fa-ribbon"></i> HIV Counselling</a>
                                    <a href="/services.php#marriage"><i class="fas fa-heart"></i> Marriage Counselling</a>
                                    <a href="/services.php#peer"><i class="fas fa-user-friends"></i> Peer Counselling</a>
                                </div>
                                <div class="dropdown-col">
                                    <h4><i class="fas fa-briefcase"></i> Career Guidance</h4>
                                    <a href="/services.php#youth"><i class="fas fa-graduation-cap"></i> Empowering Youth</a>
                                    <a href="/services.php#school"><i class="fas fa-school"></i> School Outreach</a>
                                    <a href="/services.php#employment"><i class="fas fa-handshake"></i> Employment Guidance</a>
                                    <a href="/services.php#hr"><i class="fas fa-users-cog"></i> HR Consultation</a>
                                </div>
                                <div class="dropdown-col">
                                    <h4><i class="fas fa-hand-holding-heart"></i> Advocacy</h4>
                                    <a href="/services.php#advocacy"><i class="fas fa-bullhorn"></i> Mental Health Advocacy</a>
                                    <a href="/services.php#online"><i class="fas fa-video"></i> Online Counselling</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="/gallery.php" class="<?php echo isActivePage('gallery'); ?>">Gallery</a></li>
                    <li><a href="/ebook.php" class="<?php echo isActivePage('ebook'); ?>"><i class="fas fa-book-open"></i> E-Books</a></li>
                    <li><a href="/contact.php" class="<?php echo isActivePage('contact'); ?>">Contact</a></li>
                </ul>

                <!-- CTA Button -->
                <a href="/contact.php" class="btn btn-primary nav-cta">
                    <i class="fas fa-calendar-check"></i> Book Session
                </a>

                <!-- Mobile Toggle -->
                <button class="hamburger" id="hamburger" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
            </nav>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>
