<?php
/**
 * Storage Symlink Creator for cPanel
 * 
 * This script creates the necessary symlink from public/storage to storage/app/public
 * Upload this file to your application root and run it once via browser
 * Example: https://zealotagriworks.com/create_storage_link.php
 * 
 * IMPORTANT: Delete this file after running it successfully
 */

// Define paths
$targetPath = __DIR__ . '/storage/app/public';
$linkPath = __DIR__ . '/public/storage';

// Check if target directory exists
if (!is_dir($targetPath)) {
    die("ERROR: Target directory does not exist: {$targetPath}");
}

// Check if symlink already exists
if (file_exists($linkPath)) {
    if (is_link($linkPath)) {
        echo "✓ Symlink already exists at: {$linkPath}<br>";
        echo "✓ Points to: " . readlink($linkPath) . "<br>";
        echo "<br><strong style='color: green;'>Storage link is working correctly!</strong><br>";
        echo "<br><em>You can now delete this file.</em>";
    } else {
        echo "ERROR: A file or directory already exists at: {$linkPath}<br>";
        echo "Please remove it manually and run this script again.";
    }
    exit;
}

// Create the symlink
if (symlink($targetPath, $linkPath)) {
    echo "✓ SUCCESS: Symlink created successfully!<br>";
    echo "✓ Link: {$linkPath}<br>";
    echo "✓ Target: {$targetPath}<br>";
    echo "<br><strong style='color: green;'>Storage link has been created successfully!</strong><br>";
    echo "<br><em style='color: red;'>IMPORTANT: Delete this file now for security.</em>";
} else {
    echo "ERROR: Failed to create symlink.<br>";
    echo "This could be due to:<br>";
    echo "1. Insufficient permissions<br>";
    echo "2. Server configuration restrictions<br>";
    echo "3. PHP safe_mode or open_basedir restrictions<br>";
    echo "<br>Contact your hosting provider if this persists.";
}
?>
