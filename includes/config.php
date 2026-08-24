<?php
session_start();

// Site details
define('SITE_NAME', 'Reid & McGlade Property Group');
define('SITE_TAGLINE', 'Turning your property goals into reality');
define('SITE_PHONE', '+44 1352 762300');
define('SITE_EMAIL', 'info@reidandmcgladepropertygroup.co.uk');
define('ADMIN_EMAIL', 'admin@reidandmcgladepropertygroup.co.uk');
define('ADMIN_PASSWORD_HASH', password_hash('reidandmcgladepropertygroup', PASSWORD_DEFAULT));

// Address
define('SITE_ADDRESS', '52 Church Street, Flint, CH6 5AE');
define('SITE_COUNTY', 'Flintshire, UK');

// Service areas
define('SERVICE_AREAS', [
    'Flintshire', 'Mold', 'Chester', 'Cheshire West and Chester',
    'Rhyl', 'Ruthin', 'Wrexham', 'Holywell', 'Cheshire East',
    'Denbighshire', 'Conwy', 'Deganwy', 'Flint'
]);

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('DATA_PATH', ROOT_PATH . '/data');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Social links
define('FACEBOOK_URL', 'https://www.facebook.com/ReidandMcgladePropertyGroup');
define('INSTAGRAM_URL', 'https://www.instagram.com/reidandmcgladepropertygroup');
define('LINKEDIN_URL', '#');
define('TWITTER_URL', '#');

// Email (using mail() for simplicity; PHPMailer can be added)
?>
