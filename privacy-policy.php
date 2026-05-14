<?php
/**
 * privacy-policy Page Template
 */

// Set page variables
$page_title = "Privacy Policy - Ashton Ross Law";
$page_description = "";
$current_page = "privacy-policy.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/privacy-policy-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
