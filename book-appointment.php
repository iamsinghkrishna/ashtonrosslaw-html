<?php
/**
 * book-appointment Page Template
 */

// Set page variables
$page_title = "Book Appointment | Ashton Ross Law";
$page_description = "Book an appointment with Ashton Ross Law to discuss your legal matter with a qualified solicitor at our London office.";
$current_page = "book-appointment.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/book-appointment-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
