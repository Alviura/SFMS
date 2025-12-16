<?php
/**
 * Force Storage Symlink Script
 * 
 * This script forcefully removes the existing public/storage directory
 * and creates a proper symbolic link to storage/app/public
 * 
 * USAGE: https://pms.kingsmartfarm.com/force_storage_symlink.php
 * 
 * ⚠️ DELETE THIS FILE AFTER USE FOR SECURITY!
 */

// Set execution time limit
set_time_limit(300);

// Function to recursively delete a directory
function deleteDirectory($dir) {
    if (!file_exists($dir)) {
        return true;
    }
    
    if (!is_dir($dir)) {
        return unlink($dir);
    }
    
    foreach (scandir($dir) as $item) {
        if ($item == '.' || $item == '..') {
            continue;
        }
        
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        
        if (is_dir($path)) {
            deleteDirectory($path);
        } else {
            unlink($path);
        }
    }
    
    return rmdir($dir);
}

// Function to copy directory recursively
function copyDirectory($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst, 0755, true);
    
    while(($file = readdir($dir)) !== false) {
        if ($file != '.' && $file != '..') {
            if (is_dir($src . '/' . $file)) {
                copyDirectory($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    
    closedir($dir);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Force Storage Symlink</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 20px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .header p {
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 30px;
        }
        .step {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        .step h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .success {
            background: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        .success h3 { color: #28a745; }
        .error {
            background: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        .error h3 { color: #dc3545; }
        .warning {
            background: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
        }
        .warning h3 { color: #ffc107; }
        .info {
            background: #d1ecf1;
            border-left-color: #17a2b8;
            color: #0c5460;
        }
        .info h3 { color: #17a2b8; }
        code {
            background: #2d3436;
            color: #00ff00;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .progress-bar {
            background: #e9ecef;
            height: 30px;
            border-radius: 15px;
            overflow: hidden;
            margin: 20px 0;
        }
        .progress-fill {
            background: linear-gradient(90deg, #667eea, #764ba2);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            transition: width 0.5s;
        }
        ul {
            margin-left: 20px;
            line-height: 1.8;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            margin: 5px;
        }
        .badge-success { background: #28a745; color: white; }
        .badge-error { background: #dc3545; color: white; }
        .badge-warning { background: #ffc107; color: #000; }
        .badge-info { background: #17a2b8; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔗 Force Storage Symlink</h1>
            <p>Aggressive fix for storage link issues</p>
        </div>
        
        <div class="content">
            <?php
            $baseDir = __DIR__;
            $storageDir = $baseDir . '/storage/app/public';
            $publicStorageDir = $baseDir . '/public/storage';
            $backupDir = $baseDir . '/public/storage_backup_' . date('YmdHis');
            
            $totalSteps = 6;
            $currentStep = 0;
            
            function showProgress($current, $total, $message) {
                $percentage = ($current / $total) * 100;
                echo "<div class='progress-bar'>";
                echo "<div class='progress-fill' style='width: {$percentage}%'>";
                echo round($percentage) . "% - {$message}";
                echo "</div></div>";
            }
            
            // Step 1: Check storage directory
            $currentStep++;
            showProgress($currentStep, $totalSteps, "Checking directories");
            
            echo "<div class='step info'>";
            echo "<h3>📂 Step 1: Directory Check</h3>";
            
            if (!file_exists($storageDir)) {
                echo "<p>❌ Storage directory missing. Creating: <code>{$storageDir}</code></p>";
                mkdir($storageDir, 0755, true);
                echo "<p>✅ Created storage directory</p>";
            } else {
                echo "<p>✅ Storage directory exists: <code>{$storageDir}</code></p>";
            }
            
            $avatarsDir = $storageDir . '/avatars';
            if (!file_exists($avatarsDir)) {
                mkdir($avatarsDir, 0755, true);
                echo "<p>✅ Created avatars directory</p>";
            } else {
                echo "<p>✅ Avatars directory exists</p>";
            }
            echo "</div>";
            
            // Step 2: Handle existing public/storage
            $currentStep++;
            showProgress($currentStep, $totalSteps, "Handling existing directory");
            
            echo "<div class='step warning'>";
            echo "<h3>🗂️ Step 2: Removing/Backing Up Existing Directory</h3>";
            
            if (file_exists($publicStorageDir)) {
                if (is_link($publicStorageDir)) {
                    echo "<p>⚠️ Found existing symlink. Removing...</p>";
                    unlink($publicStorageDir);
                    echo "<p>✅ Old symlink removed</p>";
                } else if (is_dir($publicStorageDir)) {
                    echo "<p>⚠️ Found regular directory at <code>public/storage</code></p>";
                    echo "<p>🔄 Attempting to backup and remove...</p>";
                    
                    // Try to backup first
                    try {
                        if (copyDirectory($publicStorageDir, $backupDir)) {
                            echo "<p>✅ Backed up to: <code>{$backupDir}</code></p>";
                        }
                    } catch (Exception $e) {
                        echo "<p>⚠️ Backup failed: " . $e->getMessage() . "</p>";
                    }
                    
                    // Force delete
                    echo "<p>🗑️ Forcefully deleting directory...</p>";
                    if (deleteDirectory($publicStorageDir)) {
                        echo "<p class='badge badge-success'>✅ SUCCESS: Directory deleted</p>";
                    } else {
                        echo "<p class='badge badge-error'>❌ FAILED: Could not delete directory</p>";
                        echo "<p><strong>You must manually delete <code>public/storage</code> via FTP/File Manager</strong></p>";
                    }
                }
            } else {
                echo "<p>✅ No existing directory to remove</p>";
            }
            echo "</div>";
            
            // Step 3: Create symlink
            $currentStep++;
            showProgress($currentStep, $totalSteps, "Creating symlink");
            
            echo "<div class='step ";
            
            $symlinkCreated = false;
            
            if (!file_exists($publicStorageDir)) {
                if (function_exists('symlink')) {
                    // Try relative path first (better for most servers)
                    if (@symlink('../storage/app/public', $publicStorageDir)) {
                        $symlinkCreated = true;
                        echo "success'>";
                        echo "<h3>✅ Step 3: Symlink Created Successfully!</h3>";
                        echo "<p class='badge badge-success'>Symlink Type: Relative Path</p>";
                        echo "<p>✅ <code>public/storage</code> → <code>../storage/app/public</code></p>";
                    }
                    // Try absolute path as fallback
                    else if (@symlink($storageDir, $publicStorageDir)) {
                        $symlinkCreated = true;
                        echo "success'>";
                        echo "<h3>✅ Step 3: Symlink Created Successfully!</h3>";
                        echo "<p class='badge badge-success'>Symlink Type: Absolute Path</p>";
                        echo "<p>✅ <code>public/storage</code> → <code>{$storageDir}</code></p>";
                    } else {
                        echo "error'>";
                        echo "<h3>❌ Step 3: Symlink Creation Failed</h3>";
                        echo "<p class='badge badge-error'>Symlink function available but creation failed</p>";
                        echo "<p><strong>Possible reasons:</strong></p>";
                        echo "<ul>";
                        echo "<li>Server security settings block symlinks</li>";
                        echo "<li>Incorrect directory permissions</li>";
                        echo "<li>SELinux or similar security modules blocking</li>";
                        echo "</ul>";
                    }
                } else {
                    echo "error'>";
                    echo "<h3>❌ Step 3: Symlink Not Available</h3>";
                    echo "<p class='badge badge-error'>symlink() function is disabled</p>";
                    echo "<p>Your hosting provider has disabled symbolic links.</p>";
                }
            } else {
                echo "warning'>";
                echo "<h3>⚠️ Step 3: Directory Still Exists</h3>";
                echo "<p>Cannot create symlink because <code>public/storage</code> still exists.</p>";
                echo "<p><strong>Manual action required:</strong> Delete it via FTP/cPanel File Manager</p>";
            }
            echo "</div>";
            
            // Step 4: Test permissions
            $currentStep++;
            showProgress($currentStep, $totalSteps, "Testing permissions");
            
            echo "<div class='step info'>";
            echo "<h3>🧪 Step 4: Testing Write Permissions</h3>";
            
            $testFile = $avatarsDir . '/test_' . time() . '.txt';
            if (@file_put_contents($testFile, 'test')) {
                echo "<p>✅ Storage directory is writable</p>";
                echo "<p class='badge badge-success'>Write Test: PASSED</p>";
                @unlink($testFile);
            } else {
                echo "<p>❌ Storage directory is NOT writable</p>";
                echo "<p class='badge badge-error'>Write Test: FAILED</p>";
                echo "<p><strong>Fix:</strong> Set permissions to 755 or 775</p>";
                echo "<code>chmod -R 755 storage/app/public</code>";
            }
            echo "</div>";
            
            // Step 5: Verify symlink
            $currentStep++;
            showProgress($currentStep, $totalSteps, "Verifying symlink");
            
            echo "<div class='step ";
            if ($symlinkCreated && is_link($publicStorageDir)) {
                echo "success'>";
                echo "<h3>✅ Step 5: Symlink Verification</h3>";
                echo "<p class='badge badge-success'>Symlink is working correctly!</p>";
                
                $target = readlink($publicStorageDir);
                echo "<p>📍 Symlink points to: <code>{$target}</code></p>";
                
                // Test if symlink actually works
                if (file_exists($publicStorageDir . '/avatars')) {
                    echo "<p>✅ Symlink is functional - avatars directory accessible</p>";
                } else {
                    echo "<p>⚠️ Symlink exists but avatars directory not accessible through it</p>";
                }
            } else {
                echo "error'>";
                echo "<h3>❌ Step 5: Symlink Verification Failed</h3>";
                echo "<p>Symlink was not created successfully.</p>";
            }
            echo "</div>";
            
            // Step 6: List existing avatars
            $currentStep++;
            showProgress($currentStep, $totalSteps, "Checking for files");
            
            echo "<div class='step info'>";
            echo "<h3>📊 Step 6: Existing Files</h3>";
            
            $existingAvatars = glob($avatarsDir . '/*.*');
            if (!empty($existingAvatars)) {
                echo "<p>Found <strong>" . count($existingAvatars) . "</strong> file(s) in storage:</p>";
                echo "<ul>";
                foreach (array_slice($existingAvatars, 0, 10) as $avatar) {
                    $filename = basename($avatar);
                    $size = filesize($avatar);
                    $sizeKB = round($size / 1024, 2);
                    $publicUrl = "https://pms.kingsmartfarm.com/storage/avatars/" . $filename;
                    echo "<li>";
                    echo "<code>{$filename}</code> ({$sizeKB} KB) - ";
                    echo "<a href='{$publicUrl}' target='_blank'>Test Link</a>";
                    echo "</li>";
                }
                if (count($existingAvatars) > 10) {
                    echo "<li><em>... and " . (count($existingAvatars) - 10) . " more files</em></li>";
                }
                echo "</ul>";
            } else {
                echo "<p>No avatar files found yet. Upload one to test!</p>";
            }
            echo "</div>";
            
            // Final status
            echo "<div class='step " . ($symlinkCreated ? "success" : "error") . "'>";
            echo "<h3>🎯 Final Status</h3>";
            
            if ($symlinkCreated) {
                echo "<h2 style='color: #28a745; margin: 20px 0;'>✅ SUCCESS! Symlink Created</h2>";
                echo "<p><strong>Next steps:</strong></p>";
                echo "<ol>";
                echo "<li>Test image upload at <a href='https://pms.kingsmartfarm.com/profile' target='_blank'>your profile page</a></li>";
                echo "<li>Upload an avatar and verify it displays correctly</li>";
                echo "<li><strong>⚠️ DELETE THIS FILE (<code>force_storage_symlink.php</code>) FOR SECURITY!</strong></li>";
                echo "<li>Clear your browser cache if images don't show immediately</li>";
                echo "</ol>";
            } else {
                echo "<h2 style='color: #dc3545; margin: 20px 0;'>❌ Symlink Creation Failed</h2>";
                echo "<p><strong>Manual steps required:</strong></p>";
                echo "<ol>";
                echo "<li>Access your server via SSH or cPanel Terminal</li>";
                echo "<li>Run: <code>cd /home/kingsmar/public_html/pms</code></li>";
                echo "<li>Run: <code>php artisan storage:link</code></li>";
                echo "<li>If that fails, contact your hosting provider</li>";
                echo "</ol>";
                
                echo "<p><strong>Alternative solution:</strong></p>";
                echo "<p>Modify ProfileController.php to store files directly in <code>public/avatars</code> instead of using storage symlinks.</p>";
            }
            echo "</div>";
            ?>
        </div>
        
        <div class="footer">
            <p><strong>⚠️ SECURITY WARNING:</strong> Delete this file immediately after use!</p>
            <p style="margin-top: 10px; font-size: 14px; color: #6c757d;">
                Script executed at: <?php echo date('Y-m-d H:i:s'); ?>
            </p>
        </div>
    </div>
</body>
</html>
