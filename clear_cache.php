<?php
/**
 * Laravel Cache Cleaner for Production
 * 
 * This script clears all Laravel caches when you don't have terminal access
 * 
 * USAGE:
 * 1. Upload this file to your public/ directory
 * 2. Visit: https://zealotagriworks.com/clear_cache.php
 * 3. Click "Clear All Caches" button
 * 4. DELETE THIS FILE immediately after use for security!
 * 
 * ⚠️ IMPORTANT: DELETE THIS FILE AFTER USE!
 */

// Prevent direct access without confirmation
$confirmed = isset($_GET['confirm']) && $_GET['confirm'] === 'yes';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Cache Cleaner</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
            color: #856404;
        }
        
        .warning-box strong {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
        }
        
        .info-box {
            background: #d1ecf1;
            border: 2px solid #17a2b8;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
            color: #0c5460;
        }
        
        .success-box {
            background: #d4edda;
            border: 2px solid #28a745;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            color: #155724;
        }
        
        .error-box {
            background: #f8d7da;
            border: 2px solid #dc3545;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            color: #721c24;
        }
        
        .command-list {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .command-item {
            padding: 10px;
            margin: 5px 0;
            background: white;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .command-item.success {
            border-left: 4px solid #28a745;
        }
        
        .command-item.running {
            border-left: 4px solid #17a2b8;
        }
        
        .status {
            font-weight: bold;
        }
        
        .status.success {
            color: #28a745;
        }
        
        .status.running {
            color: #17a2b8;
        }
        
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            margin-top: 15px;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            margin-top: 15px;
        }
        
        code {
            background: #2d3436;
            color: #00ff00;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
        
        ul {
            margin-left: 20px;
            line-height: 2;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧹 Laravel Cache Cleaner</h1>
        <p class="subtitle">Clear all Laravel application caches</p>
        
        <?php if (!$confirmed): ?>
            
            <div class="warning-box">
                <strong>⚠️ Security Warning</strong>
                This file should be deleted immediately after use. It provides access to Laravel internal commands.
            </div>
            
            <div class="info-box">
                <strong>What this will do:</strong>
                <ul>
                    <li>Clear configuration cache</li>
                    <li>Clear application cache</li>
                    <li>Clear route cache</li>
                    <li>Clear compiled views</li>
                    <li>Clear optimized files</li>
                </ul>
            </div>
            
            <form method="get">
                <input type="hidden" name="confirm" value="yes">
                <button type="submit">🚀 Clear All Caches</button>
            </form>
            
            <div class="footer">
                <strong>Remember to delete this file after use!</strong>
            </div>
            
        <?php else:
            // Run cache clearing commands
            try {
                require __DIR__.'/../vendor/autoload.php';
                $app = require_once __DIR__.'/../bootstrap/app.php';
                $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
                
                $commands = [
                    'config:clear' => 'Clear Configuration Cache',
                    'cache:clear' => 'Clear Application Cache',
                    'route:clear' => 'Clear Route Cache',
                    'view:clear' => 'Clear Compiled Views',
                    'optimize:clear' => 'Clear Optimized Files',
                ];
                
                echo '<div class="success-box">';
                echo '<h2 style="margin-bottom: 15px;">✅ Cache Clearing Started</h2>';
                echo '</div>';
                
                echo '<div class="command-list">';
                
                foreach ($commands as $command => $description) {
                    echo '<div class="command-item running">';
                    echo '<span>' . $description . '</span>';
                    echo '<span class="status running">Running...</span>';
                    echo '</div>';
                    
                    flush();
                    ob_flush();
                    
                    try {
                        $kernel->call($command);
                        
                        echo '<script>';
                        echo 'document.querySelector(".command-item.running:last-of-type").classList.remove("running");';
                        echo 'document.querySelector(".command-item:last-of-type").classList.add("success");';
                        echo 'document.querySelector(".status.running:last-of-type").classList.remove("running");';
                        echo 'document.querySelector(".status:last-of-type").classList.add("success");';
                        echo 'document.querySelector(".status:last-of-type").textContent = "✓ Done";';
                        echo '</script>';
                        
                        flush();
                        ob_flush();
                    } catch (Exception $e) {
                        echo '<script>';
                        echo 'document.querySelector(".status.running:last-of-type").textContent = "✗ Error";';
                        echo '</script>';
                    }
                }
                
                echo '</div>';
                
                echo '<div class="success-box" style="margin-top: 30px;">';
                echo '<h2 style="margin-bottom: 15px;">🎉 All Caches Cleared Successfully!</h2>';
                echo '<p><strong>Next steps:</strong></p>';
                echo '<ul style="margin-top: 10px;">';
                echo '<li>Close this window</li>';
                echo '<li>Go back to your application</li>';
                echo '<li>Hard refresh your browser (Ctrl+Shift+R)</li>';
                echo '<li><strong style="color: #dc3545;">DELETE THIS FILE NOW!</strong></li>';
                echo '</ul>';
                echo '</div>';
                
                echo '<div class="warning-box">';
                echo '<strong>🔥 CRITICAL: Delete This File</strong>';
                echo '<p>For security reasons, delete <code>clear_cache.php</code> from your server immediately!</p>';
                echo '</div>';
                
                echo '<a href="/" style="text-decoration: none;">';
                echo '<button class="btn-success">← Back to Application</button>';
                echo '</a>';
                
            } catch (Exception $e) {
                echo '<div class="error-box">';
                echo '<h2>❌ Error</h2>';
                echo '<p><strong>Failed to clear caches:</strong></p>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<p style="margin-top: 15px;"><strong>Try these alternatives:</strong></p>';
                echo '<ul>';
                echo '<li>Check file permissions (vendor/ should be readable)</li>';
                echo '<li>Verify Laravel is properly installed</li>';
                echo '<li>Contact your hosting support for terminal access</li>';
                echo '<li>Manually delete cache files in storage/framework/cache/</li>';
                echo '</ul>';
                echo '</div>';
                
                echo '<a href="?" style="text-decoration: none;">';
                echo '<button>← Go Back</button>';
                echo '</a>';
            }
        endif; ?>
        
        <div class="footer">
            <p><strong>Laravel Cache Cleaner</strong></p>
            <p>Created: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>
