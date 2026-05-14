<?php
/**
 * ARL Solicitors Configuration File
 * 
 * Is file mein website ke saare static aur reusable content constants ke roop mein define hain.
 * Jab hum HTML files ko PHP templates mein convert karenge, toh yeh constants sabhi pages par use honge.
 * 
 * Usage Example (PHP files mein):
 * <?php include 'includes/config.php'; ?>
 * <title><?php echo SITE_NAME; ?></title>
 * <a href="<?php echo SITE_URL; ?>">Home</a>
 * <img src="<?php echo LOGO_URL; ?>" alt="<?php echo SITE_NAME; ?>">
 */

// Prevent direct access for security
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'ARL Solicitors');
    
    // ------------------------------------------------------------------
    // BASIC SITE SETTINGS
    // ------------------------------------------------------------------
    define('SITE_URL', 'https://arlsolicitors.co.uk'); // Production URL
    define('BASE_PATH', '/'); // Root path for relative links
    define('ASSETS_PATH', BASE_PATH . 'assets/');
    define('IMAGES_PATH', ASSETS_PATH . 'images/');
    define('CSS_PATH', ASSETS_PATH . 'css/');
    define('JS_PATH', ASSETS_PATH . 'js/');
    
    // ------------------------------------------------------------------
    // CONTACT INFORMATION
    // ------------------------------------------------------------------
    // Phone Numbers
    define('PHONE_MAIN', '+44 20 3583 3567');
    define('PHONE_FREE', '0808 164 9990'); // Free phone number if available
    define('PHONE_WHATSAPP', '+44 7552 238 235');
    
    // Email Addresses
    define('EMAIL_INFO', 'info@arlsolicitors.co.uk');
    define('EMAIL_SUPPORT', 'support@arlsolicitors.co.uk');
    
    // Physical Addresses
    define('ADDRESS_LONDON', 'Suite 312, The Axis, 10 Holloway Circus, Queensway, Birmingham, B1 1BT');
    define('ADDRESS_BIRMINGHAM', 'Suite 312, The Axis, 10 Holloway Circus, Queensway, Birmingham, B1 1BT');
    
    // Working Hours
    define('WORKING_HOURS', 'Mon - Fri: 09:00 AM - 06:00 PM');
    
    // ------------------------------------------------------------------
    // LOGO & BRANDING
    // ------------------------------------------------------------------
    define('LOGO_URL', IMAGES_PATH . 'ARL-LOGO-1.png'); // Main logo
    define('LOGO_FOOTER_URL', IMAGES_PATH . 'ARL-LOGO-WHITE.png'); // Footer logo (if different)
    define('FAVICON_URL', IMAGES_PATH . 'favicon.ico');
    define('SITE_TAGLINE', 'Expert Legal Advice You Can Trust');
    
    // ------------------------------------------------------------------
    // SOCIAL MEDIA LINKS
    // ------------------------------------------------------------------
    define('SOCIAL_FACEBOOK', 'https://www.facebook.com/arlsolicitors');
    define('SOCIAL_TWITTER', 'https://twitter.com/arlsolicitors');
    define('SOCIAL_LINKEDIN', 'https://www.linkedin.com/company/arl-solicitors');
    define('SOCIAL_INSTAGRAM', 'https://www.instagram.com/arlsolicitors');
    define('SOCIAL_YOUTUBE', 'https://www.youtube.com/@arlsolicitors');
    
    // ------------------------------------------------------------------
    // KEY PAGE URLS (Flat Structure)
    // ------------------------------------------------------------------
    define('URL_HOME', BASE_PATH . 'index.php');
    define('URL_ABOUT', BASE_PATH . 'about.php');
    define('URL_CONTACT', BASE_PATH . 'contact.php');
    define('URL_CAREERS', BASE_PATH . 'careers.php');
    define('URL_PRICING', BASE_PATH . 'pricing.php');
    define('URL_BOOK_APPOINTMENT', BASE_PATH . 'book-appointment.php');
    define('URL_COMPLAINTS', BASE_PATH . 'complaints.php');
    define('URL_OUR_PEOPLE', BASE_PATH . 'our-people.php');
    define('URL_INSIGHTS', BASE_PATH . 'insights.php');
    define('URL_SERVICES', BASE_PATH . 'services.php');
    
    // Service Pages
    define('URL_SERVICES_HOUSING', BASE_PATH . 'services-housing-disrepair.php');
    define('URL_SERVICES_FAMILY', BASE_PATH . 'services-family-law.php');
    define('URL_SERVICES_LITIGATION', BASE_PATH . 'services-civil-and-commercial-litigation.php');
    define('URL_SERVICES_CORPORATE_IMMIGRATION', BASE_PATH . 'services-corporate-immigration.php');
    define('URL_SERVICES_PRIVATE_IMMIGRATION', BASE_PATH . 'services-private-immigration.php');
    define('URL_SERVICES_ATTESTATION', BASE_PATH . 'services-certification-attestation.php');
    
    // Legal & Policy Pages
    define('URL_TERMS', BASE_PATH . 'terms-and-conditions.php');
    define('URL_PRIVACY', BASE_PATH . 'privacy-policy.php');
    define('URL_COOKIES', BASE_PATH . 'cookie-policy-uk.php');
    
    // Language Versions
    define('URL_FARSI', BASE_PATH . 'farsi.php');
    define('URL_TURKCE', BASE_PATH . 'turkce.php');
    define('URL_GREEK', BASE_PATH . 'greek.php');
    define('URL_ESPANOL', BASE_PATH . 'espanol.php');
    define('URL_PORTUGUES', BASE_PATH . 'portugues.php');
    
    // ------------------------------------------------------------------
    // SEO & METADATA DEFAULTS
    // ------------------------------------------------------------------
    define('DEFAULT_META_DESCRIPTION', 'ARL Solicitors provides expert legal services in Immigration, Housing Disrepair, Family Law, and Commercial Litigation. Contact us for a consultation.');
    define('DEFAULT_META_KEYWORDS', 'Solicitors, Immigration Lawyer, Housing Disrepair, Family Law, Legal Advice UK, ARL Solicitors');
    define('ADMIN_EMAIL', 'admin@arlsolicitors.co.uk');
    
    // ------------------------------------------------------------------
    // API & THIRD PARTY INTEGRATIONS (Placeholders)
    // ------------------------------------------------------------------
    define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY_HERE');
    define('RECAPTCHA_SITE_KEY', 'YOUR_RECAPTCHA_SITE_KEY_HERE');
    define('RECAPTCHA_SECRET_KEY', 'YOUR_RECAPTCHA_SECRET_KEY_HERE');
    define('GOOGLE_ANALYTICS_ID', 'G-XXXXXXXXXX'); // Replace with actual ID
    
    // ------------------------------------------------------------------
    // FORM ACTION URLS
    // ------------------------------------------------------------------
    define('FORM_CONTACT_ACTION', BASE_PATH . 'process-contact.php');
    define('FORM_APPOINTMENT_ACTION', BASE_PATH . 'process-appointment.php');
    define('FORM_COMPLAINT_ACTION', BASE_PATH . 'process-complaint.php');
}
?>
