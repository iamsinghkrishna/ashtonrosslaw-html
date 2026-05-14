<?php
/**
 * contact Page Template
 */

// Set page variables
$page_title = "Contact | Ashton Ross Law London";
$page_description = "Contact Ashton Ross Law in London to make an enquiry or speak with a member of the legal team regarding your matter.";
$current_page = "contact.html";
$body_class = "page-template-default page";

// Include header
$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/contact-content.php'; ?>
</main>

<?php
// Include footer
$include_footer = true;
include 'includes/footer.php';
?>
