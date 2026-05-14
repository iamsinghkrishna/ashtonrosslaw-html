#!/usr/bin/env python3
import os
import re
from pathlib import Path

root_dir = Path('/workspace')
includes_dir = root_dir / 'includes'

# Ensure includes directory exists
includes_dir.mkdir(exist_ok=True)

# Find all HTML files excluding wp-content, node_modules, and backup files
html_files = []
for html_file in root_dir.rglob('*.html'):
    path_str = str(html_file)
    if ('wp-content' not in path_str and 
        'node_modules' not in path_str and
        '_downloads.html' not in path_str and
        'index_backup.html' not in path_str):
        html_files.append(html_file)

print(f"Total HTML files found: {len(html_files)}")

def extract_content(content, start_marker, end_marker):
    """Extract content between two markers"""
    start_pos = content.find(start_marker)
    end_pos = content.find(end_marker)
    
    if start_pos != -1 and end_pos != -1:
        return content[start_pos + len(start_marker):end_pos]
    return None

def generate_base_name(file_path):
    """Generate base name for PHP file from HTML file path"""
    relative_path = file_path.relative_to(root_dir)
    
    # Handle index.html in subdirectories
    if relative_path.name == 'index.html':
        dir_name = str(relative_path.parent)
        if dir_name == '.':
            return 'index'
        else:
            return dir_name.replace('/', '-')
    else:
        return relative_path.stem

# Process each HTML file
converted_count = 0
skipped_count = 0

for html_file in html_files:
    try:
        content = html_file.read_text(encoding='utf-8')
        
        # Skip if already converted
        if '<?php include' in content or 'include __DIR__' in content:
            print(f"Skipping (already converted): {html_file}")
            skipped_count += 1
            continue
        
        # Try to extract main content with various markers
        main_content = None
        
        # Try custom markers first
        main_content = extract_content(content, '<!-- Main Content Start -->', '<!-- Main Content End -->')
        
        # Try elementor markers
        if not main_content:
            main_content = extract_content(content, '<!-- Elementor Start -->', '<!-- Elementor End -->')
        
        # Try main tag
        if not main_content:
            match = re.search(r'<main[^>]*>.*?</main>', content, re.DOTALL)
            if match:
                main_content = match.group(0)
        
        # Try body content excluding header/footer
        if not main_content:
            body_match = re.search(r'<body[^>]*>(.*?)</body>', content, re.DOTALL)
            if body_match:
                body_content = body_match.group(1)
                # Remove common header/footer patterns
                main_content = body_content
        
        if not main_content:
            print(f"Could not extract content from: {html_file}")
            continue
        
        base_name = generate_base_name(html_file)
        php_file = root_dir / f"{base_name}.php"
        content_file = includes_dir / f"{base_name}-content.php"
        
        # Skip if PHP file already exists
        if php_file.exists():
            print(f"Skipping (PHP exists): {php_file}")
            skipped_count += 1
            continue
        
        # Save content file
        content_file.write_text(main_content.strip(), encoding='utf-8')
        print(f"Created content file: {content_file}")
        
        # Create PHP template
        php_template = f"""<?php
require_once __DIR__ . '/includes/config.php';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
include __DIR__ . '/includes/{base_name}-content.php';
include __DIR__ . '/includes/footer.php';
"""
        php_file.write_text(php_template, encoding='utf-8')
        print(f"Created PHP file: {php_file}")
        
        converted_count += 1
        
    except Exception as e:
        print(f"Error processing {html_file}: {e}")

print(f"\n=== Conversion Summary ===")
print(f"Converted: {converted_count} files")
print(f"Skipped: {skipped_count} files")
print(f"Total processed: {converted_count + skipped_count} files")
print("Conversion complete!")
