<?php
/**
 * our-people Page Template
 */

// Set page variables
$page_title = "Our People | Ashton Ross Law Legal Team";
$page_description = "Meet the legal team at Ashton Ross Law, including experienced solicitors and paralegals supporting clients across immigration, litigation, and housing matters.";
$current_page = "our-people.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/our-people-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
