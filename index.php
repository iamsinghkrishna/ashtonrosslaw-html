<?php
/**
 * index.php - Homepage
 * Ashton Ross Law Solicitors
 */

// Set page variables
$page_title = "Ashton Ross Law Solicitors UK | Litigation Immigration Housing Law";
$page_description = "Ashton Ross Law is a London-based law firm specialising in immigration, litigation, and housing law, offering clear advice and fixed-fee legal services.";
$current_page = "index.php";
$body_class = "home wp-singular page-template-default page page-id-219 wp-custom-logo wp-embed-responsive wp-theme-hello-elementor wp-child-theme-hello-elementor-child hello-elementor-default elementor-default elementor-template-full-width elementor-kit-7 elementor-page elementor-page-219";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<div id="content" class="site-content">
<?php include 'includes/home-content.php'; ?>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>
