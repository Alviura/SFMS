<?php
/**
 * Storage Link Fix Script for Production Server
 * 
 * This script fixes the storage link issue on the live server where
 * the symbolic link from public/storage to storage/app/public is missing.
 * 
 * Run this file by accessing it directly through your browser:
 * https://pms.kingsmartfarm.com/fix_storage_link.php
 * 
 * Then DELETE this file after running it for security purposes.
 */

// Security: Only allow execution from specific IP or with a secret key
// Uncomment and set your IP address for additional security
// $allowed_ips = ['YOUR_IP_ADDRESS'];
// if (!in_array($_SERVER['REMOTE_ADDR'], $allowed_ips)) {
//     die('Access denied');
// }

echo "<!DOCTYPE html>
<html>
<head>
    <title>Storage Link Fix</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: #28a745;
            padding: 15px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin: 20px 0;
        }
        .error {
            color: #dc3545;
            padding: 15px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info {
            color: #0c5460;
            padding: 15px;
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 5px;
            margin: 20px 0;
        }
        .warning {
            color: #856404;
            padding: 15px;
            background: #fff3cd;
            border: 1px solid #ffeeba;
            border-radius: 5px;
            margin: 20px 0;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        h2 {
            color: #555;
            margin-top: 30px;
        }
        ul {
            line-height: 1.8;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 Storage Link Fix Script</h1>
";

$baseDir = __DIR__;
$storageDir = $baseDir . '/storage/app/public';
$publicStorageDir = $baseDir . '/public/storage';

echo "<h2>📋 Current Status</h2>";

// Check if storage/app/public exists
if (!file_exists($storageDir)) {
    echo "<div class='error'>❌ Storage directory does not exist: <code>$storageDir</code></div>";
    echo "<p>Creating directory...</p>";
    mkdir($storageDir, 0755, true);
    echo "<div class='success'>✅ Created storage directory</div>";
} else {
    echo "<div class='success'>✅ Storage directory exists: <code>$storageDir</code></div>";
}

// Check if storage/app/public/avatars exists
$avatarsDir = $storageDir . '/avatars';
if (!file_exists($avatarsDir)) {
    echo "<div class='info'>ℹ️ Avatars directory does not exist. Creating it...</div>";
    mkdir($avatarsDir, 0755, true);
    echo "<div class='success'>✅ Created avatars directory</div>";
} else {
    echo "<div class='success'>✅ Avatars directory exists</div>";
}

echo "<h2>🔗 Fixing Storage Link</h2>";

// Check if public/storage already exists
if (file_exists($publicStorageDir)) {
    if (is_link($publicStorageDir)) {
        echo "<div class='info'>ℹ️ Symbolic link already exists. Removing old link...</div>";
        unlink($publicStorageDir);
    } else if (is_dir($publicStorageDir)) {
        echo "<div class='warning'>⚠️ A directory exists at <code>public/storage</code>. This needs to be a symlink.</div>";
        echo "<div class='info'>ℹ️ Attempting to convert directory to symlink...</div>";
        
        // Try to remove the directory (if empty)
        if (@rmdir($publicStorageDir)) {
            echo "<div class='success'>✅ Removed existing directory</div>";
        } else {
            // Directory not empty, try to rename it
            $backupDir = $baseDir . '/public/storage_backup_' . date('YmdHis');
            if (rename($publicStorageDir, $backupDir)) {
                echo "<div class='success'>✅ Backed up existing directory to: <code>$backupDir</code></div>";
            } else {
                echo "<div class='error'>❌ Could not remove or backup existing directory. Please do this manually.</div>";
                echo "<p><strong>Manual steps:</strong></p>";
                echo "<ol>
                    <li>Connect to your server via FTP/File Manager</li>
                    <li>Navigate to the <code>public</code> folder</li>
                    <li>Delete or rename the <code>storage</code> directory</li>
                    <li>Run this script again</li>
                </ol>";
                die();
            }
        }
    }
}

// Try to create symlink
echo "<div class='info'>ℹ️ Attempting to create symbolic link...</div>";

if (function_exists('symlink')) {
    if (@symlink($storageDir, $publicStorageDir)) {
        echo "<div class='success'>✅ <strong>SUCCESS!</strong> Symbolic link created successfully!</div>";
        echo "<p>Link: <code>$publicStorageDir</code> → <code>$storageDir</code></p>";
    } else {
        echo "<div class='error'>❌ Failed to create symbolic link. This might be due to server restrictions.</div>";
        echo "<h3>Alternative Solution (Copy Method)</h3>";
        echo "<p>Since symlinks are not available, we'll use an alternative approach...</p>";
        
        // Alternative: Create a directory and copy files
        if (!file_exists($publicStorageDir)) {
            mkdir($publicStorageDir, 0755, true);
        }
        
        // Create .htaccess to prevent direct access to storage
        $htaccess = $publicStorageDir . '/.htaccess';
        $htaccessContent = "# Allow images\n<FilesMatch \"\\.(jpg|jpeg|png|gif)$\">\n    Order allow,deny\n    Allow from all\n</FilesMatch>";
        file_put_contents($htaccess, $htaccessContent);
        
        echo "<div class='warning'>
            <h4>⚠️ Manual Configuration Required</h4>
            <p>Since symbolic links are not supported on your server, you need to update the ProfileController to use a different storage method.</p>
            <p><strong>Option 1:</strong> Use the alternative ProfileController provided in <code>ProfileController_alternative.php</code></p>
            <p><strong>Option 2:</strong> Manually copy avatar files from <code>storage/app/public/avatars</code> to <code>public/storage/avatars</code> after each upload</p>
            <p><strong>Option 3:</strong> Use a cron job to sync the directories periodically</p>
        </div>";
    }
} else {
    echo "<div class='error'>❌ The <code>symlink()</code> function is not available on this server.</div>";
    echo "<div class='warning'>Your hosting provider has disabled symbolic links. You need to use an alternative storage method.</div>";
}

echo "<h2>🧪 Testing Upload Directory</h2>";

// Test write permissions
$testFile = $avatarsDir . '/test_' . time() . '.txt';
if (@file_put_contents($testFile, 'test')) {
    echo "<div class='success'>✅ Storage directory is writable</div>";
    @unlink($testFile);
} else {
    echo "<div class='error'>❌ Storage directory is NOT writable. You need to set permissions to 755 or 775.</div>";
    echo "<p><strong>Fix permissions via FTP/File Manager:</strong></p>";
    echo "<ul>
        <li>Right-click on <code>storage/app/public</code> folder</li>
        <li>Select 'File Permissions' or 'CHMOD'</li>
        <li>Set to 755 or 775</li>
        <li>Check 'Apply to subdirectories'</li>
    </ul>";
}

// Check existing avatars
$existingAvatars = glob($avatarsDir . '/*.*');
if (!empty($existingAvatars)) {
    echo "<div class='info'>ℹ️ Found " . count($existingAvatars) . " existing avatar file(s) in storage</div>";
    echo "<ul>";
    foreach ($existingAvatars as $avatar) {
        $filename = basename($avatar);
        $publicPath = "https://pms.kingsmartfarm.com/storage/avatars/" . $filename;
        echo "<li><code>$filename</code> - <a href='$publicPath' target='_blank'>Test Link</a></li>";
    }
    echo "</ul>";
} else {
    echo "<div class='info'>ℹ️ No avatar files found in storage yet</div>";
}

echo "<h2>✅ Next Steps</h2>";
echo "<ol>
    <li><strong>Test the upload:</strong> Go to <a href='https://pms.kingsmartfarm.com/profile' target='_blank'>your profile page</a> and try uploading an avatar image</li>
    <li><strong>Verify the image displays:</strong> After upload, check if the image appears correctly</li>
    <li><strong>⚠️ IMPORTANT:</strong> Delete this <code>fix_storage_link.php</code> file from your server for security reasons</li>
    <li>If the issue persists, see the manual fix instructions below</li>
</ol>";

echo "<h2>📖 Manual Fix Instructions (if symlink failed)</h2>";
echo "<div class='info'>
    <h4>If symbolic links are not supported on your server:</h4>
    <ol>
        <li><strong>Check if the fix worked:</strong> Look for <code>public/storage</code> folder</li>
        <li><strong>If symlink failed:</strong> Replace <code>app/Http/Controllers/ProfileController.php</code> with the alternative version</li>
        <li><strong>Update file storage:</strong> Use the 'public' disk instead of creating subdirectories</li>
        <li><strong>Contact support:</strong> Ask your hosting provider to enable symlink support</li>
    </ol>
    
    <h4>Alternative: Via SSH (if you have access):</h4>
    <code style='display:block; padding:10px; background:#333; color:#0f0; margin:10px 0;'>
    cd /path/to/your/project<br>
    php artisan storage:link
    </code>
</div>";

echo "<div class='warning'>
    <h4>⚠️ Security Reminder</h4>
    <p><strong>DELETE THIS FILE immediately after running it!</strong> Leaving it on your server is a security risk.</p>
</div>";

echo "
    </div>
</body>
</html>";
?>
