<?php
// Script to convert remaining HTML files to PHP templates

$includesDir = __DIR__ . '/includes';
$rootDir = __DIR__;

// Get all HTML files excluding wp-content
$htmlFiles = [];
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootDir)
);

foreach ($iterator as $file) {
    if ($file->isFile() && 
        pathinfo($file->getFilename(), PATHINFO_EXTENSION) === 'html' && 
        strpos($file->getPathname(), 'wp-content') === false &&
        strpos($file->getPathname(), 'node_modules') === false &&
        strpos($file->getPathname(), '_downloads.html') === false &&
        strpos($file->getPathname(), 'index_backup.html') === false) {
        $htmlFiles[] = $file->getPathname();
    }
}

echo "Total HTML files found: " . count($htmlFiles) . "\n";

// Function to extract content between markers
function extractContent($content, $startMarker, $endMarker) {
    $startPos = strpos($content, $startMarker);
    $endPos = strpos($content, $endMarker);
    
    if ($startPos !== false && $endPos !== false) {
        return substr($content, $startPos + strlen($startMarker), $endPos - $startPos - strlen($startMarker));
    }
    return false;
}

// Process each HTML file
foreach ($htmlFiles as $htmlFile) {
    $content = file_get_contents($htmlFile);
    
    // Skip if already converted or no content
    if (strpos($content, '<?php include') !== false) {
        echo "Skipping (already converted): $htmlFile\n";
        continue;
    }
    
    // Extract main content (between specific markers)
    $mainContent = extractContent($content, '<!-- Main Content Start -->', '<!-- Main Content End -->');
    
    if ($mainContent === false) {
        // Try alternative markers
        $mainContent = extractContent($content, '<main', '</main>');
        if ($mainContent !== false) {
            $mainContent = '<main' . $mainContent . '</main>';
        }
    }
    
    // Generate filename for PHP and content file
    $relativePath = str_replace($rootDir . '/', '', $htmlFile);
    $pathInfo = pathinfo($relativePath);
    
    // Handle index.html in subdirectories
    if ($pathInfo['basename'] === 'index.html') {
        $dirName = dirname($relativePath);
        if ($dirName === '.') {
            $baseName = 'index';
        } else {
            $baseName = str_replace('/', '-', trim($dirName, '/'));
        }
    } else {
        $baseName = $pathInfo['filename'];
    }
    
    $phpFile = $rootDir . '/' . $baseName . '.php';
    $contentFile = $includesDir . '/' . $baseName . '-content.php';
    
    // Skip if PHP file already exists
    if (file_exists($phpFile)) {
        echo "Skipping (PHP exists): $phpFile\n";
        continue;
    }
    
    // Save content file if we extracted content
    if ($mainContent !== false && !empty(trim($mainContent))) {
        file_put_contents($contentFile, $mainContent);
        echo "Created content file: $contentFile\n";
        
        // Create PHP template
        $phpTemplate = "<?php\nrequire_once __DIR__ . '/includes/config.php';\ninclude __DIR__ . '/includes/header.php';\ninclude __DIR__ . '/includes/navbar.php';\ninclude __DIR__ . '/includes/{$baseName}-content.php';\ninclude __DIR__ . '/includes/footer.php';\n";
        file_put_contents($phpFile, $phpTemplate);
        echo "Created PHP file: $phpFile\n";
    } else {
        echo "Could not extract content from: $htmlFile\n";
    }
}

echo "\nConversion complete!\n";
?>
