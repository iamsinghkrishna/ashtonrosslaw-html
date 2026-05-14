<?php
/**
 * about Page Template
 */

// Set page variables
$page_title = "About Ashton Ross Law | London Law Firm";
$page_description = "Learn about Ashton Ross Law, a London-based firm providing legal services in immigration, litigation, and housing law with a focus on clarity and professionalism.";
$current_page = "about.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/about-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
