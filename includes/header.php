<?php
/**
 * Header Template
 * Includes all head elements, meta tags, CSS links
 */

// Prevent direct access
if (!isset($include_header)) {
    die('Direct access not allowed');
}
?>
<!doctype html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <meta name='robots' content='index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' />
    
    <!-- SEO Meta Tags -->
    <title><?php echo isset($page_title) ? $page_title : SITE_TITLE; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : SITE_DESCRIPTION; ?>" />
    <link rel="canonical" href="<?php echo SITE_URL . '/' . $current_page; ?>" />
    
    <!-- Open Graph -->
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : SITE_TITLE; ?>" />
    <meta property="og:description" content="<?php echo isset($page_description) ? $page_description : SITE_DESCRIPTION; ?>" />
    <meta property="og:url" content="<?php echo SITE_URL; ?>" />
    <meta property="og:site_name" content="<?php echo SITE_NAME; ?>" />
    <meta property="og:image" content="<?php echo SITE_URL; ?>/assets/images/review-icon-box2.svg" />
    <meta name="twitter:card" content="summary_large_image" />
    
    <!-- Favicon -->
    <link rel="icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico" type="image/x-icon" />
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/elementor.min.css" />
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/frontend-lite.min.css" />
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/post-7.css" />
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/post-16.css" />
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/post-22.css" />
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css" />
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/custom.css" />
    
    <?php if (isset($additional_css)) echo $additional_css; ?>
</head>
<body class="<?php echo isset($body_class) ? $body_class : 'page-template-default page'; ?>">

<a class="skip-link screen-reader-text" href="#content">Skip to content</a>

<?php include 'navbar.php'; ?>
