<?php
/**
 * insights Page Template
 */

// Set page variables
$page_title = "Legal Insights | Ashton Ross Law";
$page_description = "Read legal insights and updates from Ashton Ross Law on immigration, litigation, and housing law, with commentary on key legal developments.";
$current_page = "insights.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/insights-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
