<?php
/**
 * careers Page Template
 */

// Set page variables
$page_title = "Careers | Ashton Ross Law";
$page_description = "Explore career opportunities at Ashton Ross Law and join a London-based legal team working across immigration, litigation, and housing law.";
$current_page = "careers.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/careers-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
