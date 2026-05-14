<?php
/**
 * complaints Page Template
 */

// Set page variables
$page_title = "Complaints Procedure | Ashton Ross Law";
$page_description = "View the complaints procedure at Ashton Ross Law, outlining how concerns are handled in line with professional and regulatory requirements.";
$current_page = "complaints.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/complaints-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
