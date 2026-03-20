<?php
// Site Configuration
define('SITE_NAME', "Let's Talk Foundation");
define('SITE_TAGLINE', 'Healing Minds. Transforming Lives. Building Futures.');
define('SITE_URL', 'https://letstalkfoundation.org');
define('SITE_EMAIL_INFO', 'info@letstalkfoundation.org');
define('SITE_EMAIL_SALES', 'sales@letstalkfoundation.org');
define('SITE_EMAIL_DIRECTOR', 'director@letstalkfoundation.org');
define('SITE_PHONE1', '0779 572037');
define('SITE_PHONE2', '0701 981677');
define('SITE_ADDRESS', "Plot 7 Kulubya Close, Bugolobi, Kampala, Uganda");
define('SITE_AUTHOR', 'Rwabuguzi Gabriel Kazigo');

// Social Media
define('SOCIAL_FACEBOOK', '#');
define('SOCIAL_TWITTER', '#');
define('SOCIAL_INSTAGRAM', '#');
define('SOCIAL_LINKEDIN', '#');
define('SOCIAL_YOUTUBE', '#');

// Current Page Helper
function isActivePage($page) {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return $current === $page ? 'active' : '';
}

// Format phone for tel: link
function formatTel($phone) {
    return '+256' . preg_replace('/[^0-9]/', '', ltrim($phone, '0'));
}
?>
