<?php
/**
 * services Page Template
 */

// Set page variables
$page_title = "Services Archive - Ashton Ross Law";
$page_description = "";
$current_page = "services.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/services-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
