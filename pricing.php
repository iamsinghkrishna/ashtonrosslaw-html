<?php
/**
 * pricing Page Template
 */

// Set page variables
$page_title = "Pricing | Ashton Ross Law Legal Fees";
$page_description = "View Ashton Ross Law’s legal fees for immigration, litigation, and housing services, with clear and transparent pricing structures.";
$current_page = "pricing.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/pricing-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
