#!/bin/bash

# List of all HTML files to convert
html_files=(
"about.html"
"book-appointment.html"
"careers.html"
"complaints.html"
"contact.html"
"cookie-policy-uk.html"
"council-flat-repairs-tenant-rights-2026.html"
"espanol.html"
"farsi.html"
"greek.html"
"insights.html"
"our-people.html"
"pricing.html"
"privacy-policy.html"
"renters-rights-act-2026-section-21.html"
"services.html"
"services-housing-disrepair.html"
"services-family-law.html"
"services-civil-and-commercial-litigation.html"
"services-certification-attestation.html"
"terms-and-conditions.html"
"turkce.html"
"portugues.html"
"british-citizenship-good-character-requirement-uk.html"
)

echo "Starting PHP conversion..."

for html_file in "${html_files[@]}"; do
    if [ -f "/workspace/$html_file" ]; then
        # Get page name without extension
        page_name="${html_file%.html}"
        
        # Find header end and footer start
        header_end=$(grep -n "</header>" "/workspace/$html_file" | head -1 | cut -d: -f1)
        footer_start=$(grep -n "<footer" "/workspace/$html_file" | head -1 | cut -d: -f1)
        html_end=$(grep -n "</html>" "/workspace/$html_file" | head -1 | cut -d: -f1)
        
        if [ -n "$header_end" ] && [ -n "$footer_start" ]; then
            # Extract content between header and footer
            content_start=$((header_end + 1))
            content_end=$((footer_start - 1))
            
            # Create content file
            sed -n "${content_start},${content_end}p" "/workspace/$html_file" > "/workspace/includes/${page_name}-content.php"
            
            # Extract title from HTML
            page_title=$(grep -o '<title>[^<]*</title>' "/workspace/$html_file" | head -1 | sed 's/<title>//;s/<\/title>//')
            
            # Extract meta description
            page_desc=$(grep -o '<meta name="description" content="[^"]*"' "/workspace/$html_file" | head -1 | sed 's/<meta name="description" content="//;s/"$//')
            
            # Create PHP template
            cat > "/workspace/${page_name}.php" << PHPEOF
<?php
/**
 * ${page_name} Page Template
 */

// Set page variables
\$page_title = "${page_title}";
\$page_description = "${page_desc}";
\$current_page = "${html_file}";
\$body_class = "page-template-default page";

// Include header
\$include_header = true;
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="content" class="site-main">
<?php include 'includes/${page_name}-content.php'; ?>
</main>

<?php
// Include footer
\$include_footer = true;
include 'includes/footer.php';
?>
PHPEOF
            
            echo "Created: ${page_name}.php and ${page_name}-content.php"
        else
            echo "Skipped: $html_file (could not find header/footer tags)"
        fi
    else
        echo "Not found: $html_file"
    fi
done

echo "Conversion complete!"
