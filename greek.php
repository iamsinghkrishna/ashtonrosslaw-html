<?php
/**
 * greek Page Template
 */

// Set page variables
$page_title = "Ελληνικά Δικηγορικό Γραφείο στο Λονδίνο | Ashton Ross Law";
$page_description = "Ελληνόφωνο δικηγορικό γραφείο στο Λονδίνο με εξειδίκευση στη μετανάστευση, το οικογενειακό δίκαιο και αστικές διαφορές. Επικοινωνήστε για διαβούλευση.";
$current_page = "greek.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/greek-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
